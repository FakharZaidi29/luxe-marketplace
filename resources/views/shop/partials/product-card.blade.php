<div class="group flex flex-col h-full">
    <a href="{{ route('product.show', $product->slug) }}" class="block">
        <div class="aspect-square bg-neutral-100 dark:bg-neutral-900 overflow-hidden relative">
            @if ($product->image)
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
            @else
                <div class="w-full h-full flex items-center justify-center text-neutral-300 dark:text-neutral-700 font-serif text-sm">No Image</div>
            @endif
        </div>
        <div class="pt-3">
            <div class="text-[10px] tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-1 truncate">
                {{ $product->category->name ?? $product->seller->shop_name ?? '' }}
            </div>
            <div class="font-serif text-base text-neutral-900 dark:text-white leading-snug truncate">{{ $product->name }}</div>
            <div class="flex items-center justify-between mt-1">
                <span class="text-sm font-medium text-neutral-700 dark:text-neutral-300">${{ number_format($product->price, 2) }}</span>
                @if ($product->reviewsCount() > 0)
                    <span class="text-[11px] text-gold-600 dark:text-gold-400 flex items-center gap-0.5">
                        ★ {{ $product->averageRating() }} <span class="text-neutral-400 dark:text-neutral-500">({{ $product->reviewsCount() }})</span>
                    </span>
                @endif
            </div>
        </div>
    </a>

    <div class="flex items-stretch mt-2 mt-auto">
        <form action="{{ route('cart.add') }}" method="POST" class="add-to-cart-form flex-1 min-w-0">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <button type="submit" class="w-full border border-neutral-900 dark:border-neutral-200 {{ auth()->check() ? '-mr-px' : '' }} text-neutral-900 dark:text-neutral-100 text-[10px] tracking-wider uppercase py-1.5 hover:bg-neutral-900 hover:text-white dark:hover:bg-white dark:hover:text-neutral-900 transition-colors">
                Add to Bag
            </button>
        </form>

        @auth
            <form action="{{ route('wishlist.toggle', $product) }}" method="POST" class="shrink-0">
                @csrf
                @php $wishlisted = $product->isWishlistedBy(auth()->id()); @endphp
                <button type="submit"
                        title="{{ $wishlisted ? 'Remove from wishlist' : 'Add to wishlist' }}"
                        class="h-full w-8 flex items-center justify-center border text-xs {{ $wishlisted ? 'border-gold-500 text-gold-600 dark:text-gold-400' : 'border-neutral-300 dark:border-neutral-700 text-neutral-400 dark:text-neutral-500' }} hover:border-gold-500 hover:text-gold-600 dark:hover:text-gold-400 transition-colors">
                    {{ $wishlisted ? '♥' : '♡' }}
                </button>
            </form>
        @endauth
    </div>
</div>
