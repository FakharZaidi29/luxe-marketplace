@extends('layouts.shop')
@section('title', 'All Products')
@section('breadcrumbs')
    <a href="{{ route('admin.dashboard') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Admin</a> / Products
@endsection

@section('content')
    @include('admin.partials.nav')

    <h1 class="text-2xl font-bold mb-6">All Products</h1>

    <div class="bg-white rounded-2xl shadow-md overflow-x-auto dark:bg-gray-800">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-500 dark:bg-gray-900 dark:text-gray-400">
                <tr>
                    <th class="p-3">Name</th><th class="p-3">Seller</th><th class="p-3">Category</th>
                    <th class="p-3">Price</th><th class="p-3">Status</th><th class="p-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($products as $p)
                    <tr>
                        <td class="p-3">{{ $p->name }}</td>
                        <td class="p-3">{{ $p->seller->shop_name ?? $p->seller->name ?? '—' }}</td>
                        <td class="p-3">{{ $p->category->name ?? '—' }}</td>
                        <td class="p-3">${{ number_format($p->price, 2) }}</td>
                        <td class="p-3">
                            <span class="px-2 py-1 rounded-full text-xs {{ $p->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $p->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="p-3 space-x-2">
                            <form action="{{ route('admin.products.update', $p) }}" method="POST" class="inline">
                                @csrf @method('PUT')
                                <input type="hidden" name="is_active" value="{{ $p->is_active ? 0 : 1 }}">
                                <button class="text-gold-600 dark:text-gold-400">{{ $p->is_active ? 'Deactivate' : 'Activate' }}</button>
                            </form>
                            <form action="{{ route('admin.products.destroy', $p) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Delete this product?')">
                                @csrf @method('DELETE')
                                <button class="text-red-500">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-6 text-center text-gray-400 dark:text-gray-500">No products yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
