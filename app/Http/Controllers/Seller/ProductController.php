<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::where('seller_id', Auth::id())->latest()->get();
        return view('seller.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('seller.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['seller_id'] = Auth::id();
        $data['slug'] = Str::slug($data['name']).'-'.Str::random(5);
        $data['image'] = $this->handleUpload($request);
        $data['is_active'] = $request->has('is_active');

        Product::create($data);

        return redirect()->route('seller.products.index')->with('success', 'Product created.');
    }

    public function edit(Product $product)
    {
        abort_if($product->seller_id !== Auth::id(), 403);
        $categories = Category::all();
        return view('seller.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        abort_if($product->seller_id !== Auth::id(), 403);
        $data = $this->validateData($request);
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $this->handleUpload($request);
        }

        $product->update($data);

        return redirect()->route('seller.products.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        abort_if($product->seller_id !== Auth::id(), 403);
        $product->delete();
        return back()->with('success', 'Product deleted.');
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
}