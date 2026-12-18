@extends('layouts.shop')
@section('title', 'Shop')
@section('breadcrumbs')
    <a href="{{ route('home') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Home</a> / Shop
@endsection

@section('content')
    <h1 class="font-serif text-3xl font-semibold text-neutral-900 dark:text-white mb-10">The Collection</h1>

    <div class="flex flex-col md:flex-row gap-12">
        <aside class="w-full md:w-56 shrink-0">
            <h3 class="text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-4">Categories</h3>
            <ul class="space-y-2.5 text-sm">
                <li>
                    <a href="{{ route('shop.index') }}"
                       class="{{ request('category') ? 'text-neutral-500 dark:text-neutral-400' : 'text-gold-600 dark:text-gold-400 font-medium' }} hover:text-gold-600 dark:hover:text-gold-400">
                        All
                    </a>
                </li>
                @foreach ($categories as $cat)
                    <li>
                        <a href="{{ route('shop.index', ['category' => $cat->slug]) }}"
                           class="{{ request('category') === $cat->slug ? 'text-gold-600 dark:text-gold-400 font-medium' : 'text-neutral-500 dark:text-neutral-400' }} hover:text-gold-600 dark:hover:text-gold-400">
                            {{ $cat->name }} <span class="text-neutral-300 dark:text-neutral-600">({{ $cat->products_count }})</span>
                        </a>
                    </li>
                @endforeach
            </ul>

            <form action="{{ route('shop.index') }}" method="GET" class="mt-10">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..."
                       class="w-full border-0 border-b border-neutral-300 dark:border-neutral-700 bg-transparent focus:ring-0 focus:border-gold-500 text-sm px-0 py-2">
                <button class="mt-4 w-full bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 text-xs tracking-widest uppercase py-2.5 hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors">Search</button>
            </form>
        </aside>

        <div class="flex-1">
            <div class="flex items-center justify-between mb-6">
                <p class="text-sm text-neutral-400 dark:text-neutral-500">{{ $products->total() }} {{ Str::plural('item', $products->total()) }}</p>
                <form action="{{ route('shop.index') }}" method="GET">
                    @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                    @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
                    <select name="sort" onchange="this.form.submit()" class="border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 text-xs tracking-wide uppercase py-2">
                        <option value="newest" {{ request('sort', 'newest') === 'newest' ? 'selected' : '' }}>Newest</option>
                        <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="rating" {{ request('sort') === 'rating' ? 'selected' : '' }}>Highest Rated</option>
                        <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Most Reviewed</option>
                    </select>
                </form>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-x-6 sm:gap-x-8 gap-y-14">
                @forelse ($products as $product)
                    @include('shop.partials.product-card', ['product' => $product])
                @empty
                    <p class="text-neutral-400 col-span-full">No products found.</p>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $products->links() }}
            </div>
        </div>
    </div>
@endsection
