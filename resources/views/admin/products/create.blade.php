@extends('layouts.shop')
@section('title', 'Add Product')
@section('breadcrumbs')
    <a href="{{ route('admin.dashboard') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Admin</a> /
    <a href="{{ route('admin.products.index') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Products</a> / Add
@endsection

@section('content')
    @include('admin.partials.nav')

    <h1 class="font-serif text-3xl font-semibold text-neutral-900 dark:text-white mb-10">Add Product</h1>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data"
          class="border border-neutral-200 dark:border-neutral-800 p-8 space-y-6 max-w-xl">
        @csrf
        @include('admin.products._form')
        <button class="w-full py-3 bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 text-xs tracking-widest uppercase hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors">
            Create Product
        </button>
    </form>
@endsection
