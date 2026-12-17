@extends('layouts.shop')
@section('title', 'Edit Category')
@section('breadcrumbs')
    <a href="{{ route('admin.dashboard') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Admin</a> /
    <a href="{{ route('admin.categories.index') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Categories</a> / Edit
@endsection

@section('content')
    @include('admin.partials.nav')

    <h1 class="text-2xl font-bold mb-6">Edit Category</h1>
    <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="bg-white rounded-2xl shadow-md p-6 space-y-4 max-w-md dark:bg-gray-800">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-medium mb-1">Name</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="w-full border-gray-300 rounded-md dark:border-gray-600">
        </div>
        <button class="w-full text-white py-2.5 rounded-none font-semibold bg-neutral-900 dark:bg-white dark:text-neutral-900 hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors tracking-widest uppercase">Update</button>
    </form>
@endsection
