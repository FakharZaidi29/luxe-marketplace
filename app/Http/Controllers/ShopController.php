<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ShopController extends Controller
{
    const RECENTLY_VIEWED_KEY = 'recently_viewed';
    const RECENTLY_VIEWED_MAX = 8;
    public function home()
    {
        $featured = Product::where('is_active', true)->with('reviews')->latest()->take(8)->get();
        $categories = Category::withCount('products')->get();

        $reviews = Review::approved()
            ->with(['user', 'product'])
            ->latest()
            ->take(6)
            ->get();

        return view('shop.home', compact('featured', 'categories', 'reviews'));
    }

    public function index(Request $request)
    {
        $query = Product::where('is_active', true);

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }

        $query->withCount('approvedReviews')->withAvg('approvedReviews', 'rating')->with('reviews');

        switch ($request->get('sort')) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'rating':
                $query->orderByDesc('approved_reviews_avg_rating');
                break;
            case 'popular':
                $query->orderByDesc('approved_reviews_count');
                break;
            default:
                $query->latest();
        }

        $products = $query->paginate(9)->withQueryString();
        $categories = Category::withCount('products')->get();

        return view('shop.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        $product->load(['reviews.user', 'wishlists', 'images']);

        $related = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->take(4)->get();

        $recentlyViewed = $this->recentlyViewedProducts($product->id);
        $this->trackRecentlyViewed($product->id);

        return view('shop.show', compact('product', 'related', 'recentlyViewed'));
    }

    private function recentlyViewedProducts(?int $excludeId = null)
    {
        $ids = array_filter(Session::get(self::RECENTLY_VIEWED_KEY, []), fn ($id) => $id !== $excludeId);

        if (empty($ids)) {
            return collect();
        }

        $products = Product::whereIn('id', $ids)->where('is_active', true)->get()->keyBy('id');

        // preserve most-recent-first order from the session list
        return collect($ids)->map(fn ($id) => $products->get($id))->filter()->values();
    }

    private function trackRecentlyViewed(int $productId): void
    {
        $ids = Session::get(self::RECENTLY_VIEWED_KEY, []);
        $ids = array_values(array_filter($ids, fn ($id) => $id !== $productId));
        array_unshift($ids, $productId);
        $ids = array_slice($ids, 0, self::RECENTLY_VIEWED_MAX);
        Session::put(self::RECENTLY_VIEWED_KEY, $ids);
    }
}