@extends('layouts.shop')
@section('title', 'Edit Product')
@section('breadcrumbs')
    <a href="{{ route('admin.dashboard') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Admin</a> /
    <a href="{{ route('admin.products.index') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Products</a> / Edit
@endsection

@section('content')
    @include('admin.partials.nav')

    <h1 class="font-serif text-3xl font-semibold text-neutral-900 dark:text-white mb-2">{{ $product->name }}</h1>
    <p class="text-sm text-neutral-400 dark:text-neutral-500 mb-10">
        Seller: {{ $product->seller->shop_name ?? $product->seller->name }}
    </p>

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data"
          class="border border-neutral-200 dark:border-neutral-800 p-8 space-y-6 max-w-xl">
        @csrf @method('PUT')
        @include('admin.products._form', ['product' => $product])
        <button class="w-full py-3 bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 text-xs tracking-widest uppercase hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors">
            Save Changes
        </button>
    </form>

    <a href="{{ route('admin.products.index') }}" class="inline-block mt-6 text-xs tracking-widest uppercase text-gold-600 dark:text-gold-400 border-b border-gold-500">
        &larr; Back to Products
    </a>
@endsection
