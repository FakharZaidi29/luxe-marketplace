@extends('layouts.shop')
@section('title', 'My Products')
@section('breadcrumbs')
 <a href="{{ route('home') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Home</a> / My Products
@endsection

@section('content')
 <div class="flex justify-between items-center mb-6">
 <h1 class="font-serif text-2xl font-semibold text-neutral-900 dark:text-white">My Products</h1>
 <a href="{{ route('seller.products.create') }}" class="text-white px-4 py-2 rounded-none bg-neutral-900 dark:bg-white dark:text-neutral-900 hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors tracking-widest uppercase">+ Add Product</a>
 </div>

 <div class="border border-neutral-200 dark:border-neutral-800 overflow-x-auto">
 <table class="w-full text-sm">
 <thead class="bg-neutral-50 dark:bg-neutral-900 text-left text-neutral-500 dark:text-neutral-400 border-b border-neutral-200 dark:border-neutral-800">
 <tr>
 <th class="p-3">Image</th>
 <th class="p-3">Name</th>
 <th class="p-3">Price</th>
 <th class="p-3">Stock</th>
 <th class="p-3">Status</th>
 <th class="p-3">Actions</th>
 </tr>
 </thead>
 <tbody class="divide-y">
 @forelse ($products as $p)
 <tr>
 <td class="p-3">
 <div class="w-12 h-12 bg-neutral-100 rounded overflow-hidden dark:bg-neutral-800">
 @if ($p->image)<img src="{{ asset($p->image) }}" class="w-full h-full object-cover">@endif
 </div>
 </td>
 <td class="p-3">{{ $p->name }}</td>
 <td class="p-3">${{ number_format($p->price, 2) }}</td>
 <td class="p-3">{{ $p->stock }}</td>
 <td class="p-3">
 <span class="px-2 py-1 text-[11px] tracking-wide uppercase {{ $p->is_active ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400' : 'bg-neutral-100 text-neutral-500 dark:bg-neutral-800 dark:text-neutral-400' }}">
 {{ $p->is_active ? 'Active' : 'Inactive' }}
 </span>
 </td>
 <td class="p-3 space-x-2">
 <a href="{{ route('seller.products.edit', $p) }}" class="text-gold-600 dark:text-gold-400">Edit</a>
 <form action="{{ route('seller.products.destroy', $p) }}" method="POST" class="inline"
 onsubmit="return confirm('Delete this product?')">
 @csrf @method('DELETE')
 <button class="text-red-500">Delete</button>
 </form>
 </td>
 </tr>
 @empty
 <tr><td colspan="6" class="p-6 text-center text-neutral-400 dark:text-neutral-500">No products yet. Add your first one!</td></tr>
 @endforelse
 </tbody>
 </table>
 </div>
@endsection
