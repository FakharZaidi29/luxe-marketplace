@extends('layouts.shop')
@section('title', 'Edit Product')
@section('breadcrumbs')
 <a href="{{ route('home') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Home</a> /
 <a href="{{ route('seller.products.index') }}" class="hover:text-gold-600 dark:hover:text-gold-400">My Products</a> / Edit
@endsection

@section('content')
 <h1 class="font-serif text-3xl font-semibold text-neutral-900 dark:text-white mb-8">Edit Product</h1>

 <form action="{{ route('seller.products.update', $product) }}" method="POST" enctype="multipart/form-data"
 class="border border-neutral-200 dark:border-neutral-800 p-6 space-y-4 max-w-xl">
 @csrf
 @method('PUT')
 @include('seller.products._form')
 <button class="w-full text-white py-2.5 rounded-none font-semibold bg-neutral-900 dark:bg-white dark:text-neutral-900 hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors tracking-widest uppercase">Update Product</button>
 </form>
@endsection
