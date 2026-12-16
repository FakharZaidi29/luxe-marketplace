@extends('layouts.shop')
@section('title', $product->name)
@section('breadcrumbs')
    <a href="{{ route('home') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Home</a> /
    <a href="{{ route('shop.index') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Shop</a> /
    {{ $product->name }}
@endsection

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 gap-14">
        <div class="aspect-square bg-neutral-100 dark:bg-neutral-900 flex items-center justify-center overflow-hidden">
            @if ($product->image)
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
            @else
                <span class="font-serif text-neutral-300 dark:text-neutral-700">No Image</span>
            @endif
        </div>

        <div class="pt-2">
            <div class="text-[11px] tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-2">
                {{ $product->category->name ?? '' }}
            </div>
            <h1 class="font-serif text-3xl font-semibold text-neutral-900 dark:text-white">{{ $product->name }}</h1>
            <p class="text-neutral-400 dark:text-neutral-500 text-sm mt-2">Sold by {{ $product->seller->shop_name ?? $product->seller->name }}</p>
            <p class="text-xl text-neutral-900 dark:text-white mt-5">${{ number_format($product->price, 2) }}</p>
            <div class="w-12 h-px bg-gold-500 my-5"></div>
            <p class="text-neutral-600 dark:text-neutral-300 leading-relaxed">{{ $product->description ?: 'No description provided.' }}</p>
            <p class="text-xs tracking-wide uppercase mt-4 {{ $product->stock > 0 ? 'text-emerald-700 dark:text-emerald-400' : 'text-red-600 dark:text-red-400' }}">
                {{ $product->stock > 0 ? $product->stock.' in stock' : 'Out of stock' }}
            </p>

            <form action="{{ route('cart.add') }}" method="POST" class="mt-8 flex items-center gap-4 add-to-cart-form">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="number" name="qty" value="1" min="1" max="{{ $product->stock }}"
                       class="w-20 border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100 text-sm">
                <button type="submit" {{ $product->stock <= 0 ? 'disabled' : '' }}
                        class="flex-1 text-white dark:text-neutral-900 px-6 py-3 disabled:opacity-40 bg-neutral-900 dark:bg-white hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors text-xs tracking-widest uppercase">
                    Add to Bag
                </button>
            </form>
        </div>
    </div>

    @if ($related->count())
        <h2 class="font-serif text-2xl font-semibold text-neutral-900 dark:text-white mt-20 mb-8">You May Also Like</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-8">
            @foreach ($related as $r)
                @include('shop.partials.product-card', ['product' => $r])
            @endforeach
        </div>
    @endif
@endsection

@push('scripts')
@endpush
