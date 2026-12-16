@extends('layouts.shop')
@section('title', 'My Products')
@section('breadcrumbs')
    <a href="{{ route('home') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Home</a> / My Products
@endsection

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">My Products</h1>
        <a href="{{ route('seller.products.create') }}" class="text-white px-4 py-2 rounded-none bg-neutral-900 dark:bg-white dark:text-neutral-900 hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors tracking-widest uppercase">+ Add Product</a>
    </div>

    <div class="bg-white rounded-2xl shadow-md overflow-x-auto dark:bg-gray-800">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-500 dark:bg-gray-900 dark:text-gray-400">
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
                            <div class="w-12 h-12 bg-gray-100 rounded overflow-hidden dark:bg-gray-700">
                                @if ($p->image)<img src="{{ asset($p->image) }}" class="w-full h-full object-cover">@endif
                            </div>
                        </td>
                        <td class="p-3">{{ $p->name }}</td>
                        <td class="p-3">${{ number_format($p->price, 2) }}</td>
                        <td class="p-3">{{ $p->stock }}</td>
                        <td class="p-3">
                            <span class="px-2 py-1 rounded-full text-xs {{ $p->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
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
                    <tr><td colspan="6" class="p-6 text-center text-gray-400 dark:text-gray-500">No products yet. Add your first one!</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
