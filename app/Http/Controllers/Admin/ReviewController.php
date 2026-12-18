<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;

class ReviewController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $query = Review::with(['user', 'product']);

        if ($request->get('status') === 'pending') {
            $query->where('is_approved', false);
        } elseif ($request->get('status') === 'approved') {
            $query->where('is_approved', true);
        }

        $reviews = $query->latest()->paginate(20)->withQueryString();
        $pendingCount = Review::where('is_approved', false)->count();

        return view('admin.reviews.index', compact('reviews', 'pendingCount'));
    }

    public function approve(Review $review)
    {
        $review->update(['is_approved' => true]);

        return back()->with('success', 'Review approved — it is now visible to buyers.');
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return back()->with('success', 'Review removed.');
    }
}
