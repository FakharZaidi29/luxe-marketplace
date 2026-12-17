@extends('layouts.shop')
@section('title', 'Edit Product')
@section('breadcrumbs')
    <a href="{{ route('admin.dashboard') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Admin</a> /
    <a href="{{ route('admin.products.index') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Products</a> / Edit
@endsection

@section('content')
    @include('admin.partials.nav')

    <h1 class="text-2xl font-bold mb-6">{{ $product->name }}</h1>
    <div class="bg-white rounded-2xl shadow-md p-6 max-w-xl space-y-2 text-sm dark:bg-gray-800">
        <p><span class="text-gray-400 dark:text-gray-500">Seller:</span> {{ $product->seller->shop_name ?? $product->seller->name }}</p>
        <p><span class="text-gray-400 dark:text-gray-500">Category:</span> {{ $product->category->name ?? '—' }}</p>
        <p><span class="text-gray-400 dark:text-gray-500">Price:</span> ${{ number_format($product->price, 2) }}</p>
        <p><span class="text-gray-400 dark:text-gray-500">Stock:</span> {{ $product->stock }}</p>
        <p><span class="text-gray-400 dark:text-gray-500">Status:</span> {{ $product->is_active ? 'Active' : 'Inactive' }}</p>
        <p class="text-xs text-gray-400 mt-4 dark:text-gray-500">Product details are managed by the seller. Admin can only activate/deactivate or delete from the products list.</p>
        <a href="{{ route('admin.products.index') }}" class="inline-block mt-2 text-gold-600 dark:text-gold-400">&larr; Back to Products</a>
    </div>
@endsection
