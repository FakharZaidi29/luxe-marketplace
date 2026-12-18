@extends('layouts.shop')
@section('title', 'Categories')
@section('breadcrumbs')
 <a href="{{ route('admin.dashboard') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Admin</a> / Categories
@endsection

@section('content')
 @include('admin.partials.nav')

 <div class="flex justify-between items-center mb-6">
 <h1 class="font-serif text-2xl font-semibold text-neutral-900 dark:text-white">Categories</h1>
 <a href="{{ route('admin.categories.create') }}" class="text-white px-4 py-2 rounded-none bg-neutral-900 dark:bg-white dark:text-neutral-900 hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors tracking-widest uppercase">+ Add Category</a>
 </div>

 <div class="border border-neutral-200 dark:border-neutral-800 overflow-x-auto">
 <table class="w-full text-sm">
 <thead class="bg-neutral-50 dark:bg-neutral-900 text-left text-neutral-500 dark:text-neutral-400 border-b border-neutral-200 dark:border-neutral-800">
 <tr><th class="p-3">Name</th><th class="p-3">Products</th><th class="p-3">Actions</th></tr>
 </thead>
 <tbody class="divide-y">
 @forelse ($categories as $cat)
 <tr>
 <td class="p-3">{{ $cat->name }}</td>
 <td class="p-3">{{ $cat->products_count }}</td>
 <td class="p-3 space-x-2">
 <a href="{{ route('admin.categories.edit', $cat) }}" class="text-gold-600 dark:text-gold-400">Edit</a>
 <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" class="inline"
 onsubmit="return confirm('Delete this category?')">
 @csrf @method('DELETE')
 <button class="text-red-500">Delete</button>
 </form>
 </td>
 </tr>
 @empty
 <tr><td colspan="3" class="p-6 text-center text-neutral-400 dark:text-neutral-500">No categories yet.</td></tr>
 @endforelse
 </tbody>
 </table>
 </div>
@endsection
