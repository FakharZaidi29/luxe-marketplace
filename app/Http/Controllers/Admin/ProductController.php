<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['seller', 'category'])->latest()->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        // Admin-created products are attributed to the admin's own account
        // (products.seller_id is a required FK to users) so they show up
        // consistently wherever a product's seller is displayed.
        $data['seller_id'] = Auth::id();
        $data['slug'] = Str::slug($data['name']).'-'.Str::random(5);
        $data['image'] = $this->handleUpload($request);
        $data['is_active'] = $request->has('is_active');

        $product = Product::create($data);
        $this->handleGalleryUpload($request, $product);

        return redirect()->route('admin.products.index')->with('success', 'Product created.');
    }

    public function edit(Product $product)
    {
        $product->load('images');
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        // The toggle Activate/Deactivate buttons on the index page only ever
        // send `is_active` (no `name` field) — treat that as a lightweight
        // status flip and skip full validation; anything with a `name` field
        // is a save from the full edit form.
        if (!$request->has('name')) {
            $product->update($request->validate(['is_active' => 'required|boolean']));
            return back()->with('success', 'Product status updated.');
        }

        $data = $this->validateData($request);
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $this->handleUpload($request);
        }

        $product->update($data);
        $this->handleGalleryUpload($request, $product);

        return redirect()->route('admin.products.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Product deleted.');
    }

    public function destroyImage(ProductImage $image)
    {
        $image->delete();
        return back()->with('success', 'Image removed.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|image|max:4096',
            'gallery_images' => 'nullable|array|max:4',
            'gallery_images.*' => 'image|max:4096',
        ]);
    }

    private function handleUpload(Request $request): ?string
    {
        if (!$request->hasFile('image')) return null;
        $file = $request->file('image');
        $filename = uniqid('prod_').'.'.$file->getClientOriginalExtension();
        $file->move(public_path('uploads'), $filename);
        return 'uploads/'.$filename;
    }

    private function handleGalleryUpload(Request $request, Product $product): void
    {
        if (!$request->hasFile('gallery_images')) {
            return;
        }

        $nextOrder = (int) $product->images()->max('sort_order') + 1;

        foreach ($request->file('gallery_images') as $file) {
            $filename = uniqid('prod_gallery_').'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);

            ProductImage::create([
                'product_id' => $product->id,
                'path' => 'uploads/'.$filename,
                'sort_order' => $nextOrder++,
            ]);
        }
    }
}
