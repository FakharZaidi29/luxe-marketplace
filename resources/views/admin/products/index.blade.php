@extends('layouts.shop')
@section('title', 'All Products')
@section('breadcrumbs')
    <a href="{{ route('admin.dashboard') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Admin</a> / Products
@endsection

@section('content')
    @include('admin.partials.nav')

    @if (session('success'))
        <div class="mb-6 border border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-900 dark:bg-emerald-900/30 dark:text-emerald-400 px-4 py-3 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex flex-wrap justify-between items-center mb-10 gap-4">
        <h1 class="font-serif text-3xl font-semibold text-neutral-900 dark:text-white">All Products</h1>
        <a href="{{ route('admin.products.create') }}"
           class="inline-block px-6 py-2.5 bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 text-xs tracking-widest uppercase hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors">
            + Add Product
        </a>
    </div>

    <div class="border border-neutral-200 dark:border-neutral-800 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="text-left text-[11px] tracking-widest uppercase text-neutral-400 dark:text-neutral-500 border-b border-neutral-200 dark:border-neutral-800">
                <tr>
                    <th class="p-4 font-normal">Name</th>
                    <th class="p-4 font-normal">Seller</th>
                    <th class="p-4 font-normal">Category</th>
                    <th class="p-4 font-normal">Price</th>
                    <th class="p-4 font-normal">Status</th>
                    <th class="p-4 font-normal">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-100 dark:divide-neutral-800">
                @forelse ($products as $p)
                    <tr>
                        <td class="p-4 text-neutral-900 dark:text-white">{{ $p->name }}</td>
                        <td class="p-4 text-neutral-500 dark:text-neutral-400">{{ $p->seller->shop_name ?? $p->seller->name ?? '—' }}</td>
                        <td class="p-4 text-neutral-500 dark:text-neutral-400">{{ $p->category->name ?? '—' }}</td>
                        <td class="p-4 text-neutral-900 dark:text-white">${{ number_format($p->price, 2) }}</td>
                        <td class="p-4">
                            <span class="inline-block px-3 py-1 text-[11px] tracking-wide uppercase
                                {{ $p->is_active
                                    ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400'
                                    : 'bg-neutral-100 text-neutral-500 dark:bg-neutral-800 dark:text-neutral-400' }}">
                                {{ $p->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="p-4">
                            <div class="flex items-center gap-4 text-xs tracking-widest uppercase">
                                <a href="{{ route('admin.products.edit', $p) }}" class="text-gold-600 dark:text-gold-400 border-b border-gold-500">Edit</a>
                                <form action="{{ route('admin.products.update', $p) }}" method="POST" class="inline">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="is_active" value="{{ $p->is_active ? 0 : 1 }}">
                                    <button class="text-neutral-500 dark:text-neutral-400 border-b border-neutral-400 dark:border-neutral-600">
                                        {{ $p->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                                <form action="{{ route('admin.products.destroy', $p) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Delete this product?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600 dark:text-red-400 border-b border-red-500">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-10 text-center text-neutral-400 dark:text-neutral-500">No products yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
