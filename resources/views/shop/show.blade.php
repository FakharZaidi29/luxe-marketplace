@extends('layouts.shop')
@section('title', $product->name)
@section('breadcrumbs')
    <a href="{{ route('home') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Home</a> /
    <a href="{{ route('shop.index') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Shop</a> /
    @if ($product->category)
        <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" class="hover:text-gold-600 dark:hover:text-gold-400">{{ $product->category->name }}</a> /
    @endif
    {{ $product->name }}
@endsection

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 gap-14">
        @php $gallery = $product->allImages(); @endphp
        <div x-data="{ active: 0 }">
            <div class="aspect-square bg-neutral-100 dark:bg-neutral-900 flex items-center justify-center overflow-hidden border border-neutral-200 dark:border-neutral-800">
                @if (count($gallery))
                    @foreach ($gallery as $i => $path)
                        <img x-show="active === {{ $i }}" src="{{ asset($path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover" @if ($i > 0) style="display:none" @endif>
                    @endforeach
                @else
                    <span class="font-serif text-neutral-300 dark:text-neutral-700">No Image</span>
                @endif
            </div>
            @if (count($gallery) > 1)
                <div class="grid grid-cols-4 gap-3 mt-3">
                    @foreach ($gallery as $i => $path)
                        <button type="button" @click="active = {{ $i }}"
                                class="aspect-square bg-neutral-100 dark:bg-neutral-900 border overflow-hidden transition-all"
                                :class="active === {{ $i }} ? 'border-gold-500 ring-1 ring-gold-500' : 'border-neutral-200 dark:border-neutral-800 opacity-70 hover:opacity-100'">
                            <img src="{{ asset($path) }}" alt="" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="pt-2">
            <div class="text-[11px] tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-2">
                {{ $product->category->name ?? '' }}
            </div>
            <div class="flex items-start justify-between gap-4">
                <h1 class="font-serif text-3xl font-semibold text-neutral-900 dark:text-white">{{ $product->name }}</h1>
                @auth
                    <form action="{{ route('wishlist.toggle', $product) }}" method="POST">
                        @csrf
                        @php $wishlisted = $product->isWishlistedBy(auth()->id()); @endphp
                        <button type="submit"
                                title="{{ $wishlisted ? 'Remove from wishlist' : 'Add to wishlist' }}"
                                class="text-2xl leading-none shrink-0 {{ $wishlisted ? 'text-gold-600 dark:text-gold-400' : 'text-neutral-300 dark:text-neutral-600' }} hover:text-gold-600 dark:hover:text-gold-400 transition-colors">
                            {{ $wishlisted ? '♥' : '♡' }}
                        </button>
                    </form>
                @endauth
            </div>

            <div class="flex items-center gap-3 mt-2 text-sm">
                @if ($product->reviewsCount() > 0)
                    <span class="text-gold-600 dark:text-gold-400">{{ str_repeat('★', round($product->averageRating())) }}{{ str_repeat('☆', 5 - round($product->averageRating())) }}</span>
                    <a href="#reviews" class="text-neutral-500 dark:text-neutral-400 hover:text-gold-600 dark:hover:text-gold-400 border-b border-transparent hover:border-gold-500">
                        {{ $product->averageRating() }} · {{ $product->reviewsCount() }} {{ Str::plural('review', $product->reviewsCount()) }}
                    </a>
                @else
                    <span class="text-neutral-400 dark:text-neutral-500">No reviews yet</span>
                @endif
                <span class="text-neutral-300 dark:text-neutral-700">|</span>
                <span class="text-neutral-500 dark:text-neutral-400">SKU: P{{ str_pad($product->id, 5, '0', STR_PAD_LEFT) }}</span>
            </div>

            <p class="text-neutral-400 dark:text-neutral-500 text-sm mt-2">
                Sold by <span class="text-neutral-700 dark:text-neutral-200">{{ $product->seller->shop_name ?? $product->seller->name }}</span>
            </p>

            <p class="text-3xl font-serif text-neutral-900 dark:text-white mt-5">${{ number_format($product->price, 2) }}</p>
            <div class="w-12 h-px bg-gold-500 my-5"></div>

            <p class="text-neutral-600 dark:text-neutral-300 leading-relaxed">{{ $product->description ?: 'No description provided.' }}</p>

            <div class="flex items-center gap-2 mt-4">
                <span class="w-2 h-2 rounded-full {{ $product->stock > 0 ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                <span class="text-xs tracking-wide uppercase {{ $product->stock > 0 ? 'text-emerald-700 dark:text-emerald-400' : 'text-red-600 dark:text-red-400' }}">
                    {{ $product->stock > 0 ? ($product->stock <= 5 ? 'Only '.$product->stock.' left in stock' : 'In stock') : 'Out of stock' }}
                </span>
            </div>

            <form action="{{ route('cart.add') }}" method="POST" class="mt-6 add-to-cart-form">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <div class="flex items-center gap-4">
                    <div class="flex items-center border border-neutral-300 dark:border-neutral-700">
                        <button type="button" onclick="this.nextElementSibling.stepDown()" class="px-3 py-3 text-neutral-500 hover:text-gold-600 dark:hover:text-gold-400">&minus;</button>
                        <input type="number" name="qty" value="1" min="1" max="{{ $product->stock }}"
                               class="w-14 border-0 text-center dark:bg-neutral-900 dark:text-neutral-100 text-sm focus:ring-0">
                        <button type="button" onclick="this.previousElementSibling.stepUp()" class="px-3 py-3 text-neutral-500 hover:text-gold-600 dark:hover:text-gold-400">+</button>
                    </div>
                    <span class="text-xs text-neutral-400 dark:text-neutral-500">{{ $product->stock }} available</span>
                </div>
                <div class="flex items-center gap-3 mt-4">
                    <button type="submit" name="buy_now" value="0" {{ $product->stock <= 0 ? 'disabled' : '' }}
                            class="flex-1 text-neutral-900 dark:text-neutral-100 px-6 py-3 disabled:opacity-40 border border-neutral-900 dark:border-neutral-200 hover:bg-neutral-900 hover:text-white dark:hover:bg-white dark:hover:text-neutral-900 transition-colors text-xs tracking-widest uppercase">
                        Add to Bag
                    </button>
                    <button type="submit" name="buy_now" value="1" {{ $product->stock <= 0 ? 'disabled' : '' }}
                            class="flex-1 text-white dark:text-neutral-900 px-6 py-3 disabled:opacity-40 bg-neutral-900 dark:bg-white hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors text-xs tracking-widest uppercase">
                        Buy Now
                    </button>
                </div>
            </form>

            <div class="grid grid-cols-2 gap-4 mt-8 text-xs text-neutral-500 dark:text-neutral-400">
                <div class="flex items-start gap-2">
                    <span class="text-gold-600 dark:text-gold-400">✓</span>
                    <span>Secure checkout &amp; encrypted payment</span>
                </div>
                <div class="flex items-start gap-2">
                    <span class="text-gold-600 dark:text-gold-400">✓</span>
                    <span>7-day easy returns</span>
                </div>
                <div class="flex items-start gap-2">
                    <span class="text-gold-600 dark:text-gold-400">✓</span>
                    <span>Dispatched within 2–3 business days</span>
                </div>
                <div class="flex items-start gap-2">
                    <span class="text-gold-600 dark:text-gold-400">✓</span>
                    <span>Authenticity guaranteed by seller</span>
                </div>
            </div>

            <table class="w-full text-sm mt-8 border-t border-neutral-200 dark:border-neutral-800">
                <tbody class="divide-y divide-neutral-100 dark:divide-neutral-800">
                    <tr>
                        <td class="py-2.5 pr-4 text-neutral-400 dark:text-neutral-500 w-32">Category</td>
                        <td class="py-2.5 text-neutral-700 dark:text-neutral-200">{{ $product->category->name ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td class="py-2.5 pr-4 text-neutral-400 dark:text-neutral-500">Seller</td>
                        <td class="py-2.5 text-neutral-700 dark:text-neutral-200">{{ $product->seller->shop_name ?? $product->seller->name }}</td>
                    </tr>
                    <tr>
                        <td class="py-2.5 pr-4 text-neutral-400 dark:text-neutral-500">SKU</td>
                        <td class="py-2.5 text-neutral-700 dark:text-neutral-200">P{{ str_pad($product->id, 5, '0', STR_PAD_LEFT) }}</td>
                    </tr>
                    <tr>
                        <td class="py-2.5 pr-4 text-neutral-400 dark:text-neutral-500">Availability</td>
                        <td class="py-2.5 text-neutral-700 dark:text-neutral-200">{{ $product->stock > 0 ? $product->stock.' units in stock' : 'Out of stock' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div id="reviews" class="mt-20 max-w-2xl scroll-mt-24">
        <h2 class="font-serif text-2xl font-semibold text-neutral-900 dark:text-white mb-8">
            Reviews
            @if ($product->reviewsCount() > 0)
                <span class="text-base font-sans text-neutral-400 dark:text-neutral-500">({{ $product->reviewsCount() }})</span>
            @endif
        </h2>

        @auth
            <form action="{{ route('reviews.store', $product) }}" method="POST" class="mb-10 space-y-3">
                @csrf
                <div>
                    <label class="block text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-2">Your Rating</label>
                    <select name="rating" required class="border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 text-sm">
                        @foreach ([5,4,3,2,1] as $r)
                            <option value="{{ $r }}">{{ str_repeat('★', $r) }} ({{ $r }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-2">Comment (optional)</label>
                    <textarea name="comment" rows="3" class="w-full border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 text-sm"></textarea>
                </div>
                <button type="submit" class="bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 px-6 py-2.5 text-xs tracking-widest uppercase hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors">
                    Submit Review
                </button>
            </form>
        @else
            <p class="text-sm text-neutral-500 dark:text-neutral-400 mb-10">
                <a href="{{ route('login') }}" class="text-gold-600 dark:text-gold-400 border-b border-gold-500">Log in</a> to leave a review.
            </p>
        @endauth

        @forelse ($product->reviews as $review)
            <div class="border-t border-neutral-200 dark:border-neutral-800 py-5">
                <div class="flex items-center justify-between">
                    <span class="font-medium text-neutral-900 dark:text-white text-sm">{{ $review->user->name ?? 'Anonymous' }}</span>
                    <span class="text-gold-600 dark:text-gold-400 text-sm">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
                </div>
                @if ($review->comment)
                    <p class="text-sm text-neutral-600 dark:text-neutral-300 mt-2">{{ $review->comment }}</p>
                @endif
                <p class="text-xs text-neutral-400 dark:text-neutral-500 mt-2">{{ $review->created_at->format('d M Y') }}</p>
            </div>
        @empty
            <p class="text-sm text-neutral-400 dark:text-neutral-500">No reviews yet — be the first to share your thoughts.</p>
        @endforelse
    </div>

    @if ($related->count())
        <h2 class="font-serif text-2xl font-semibold text-neutral-900 dark:text-white mt-20 mb-8">You May Also Like</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-x-6 gap-y-8">
            @foreach ($related as $r)
                @include('shop.partials.product-card', ['product' => $r])
            @endforeach
        </div>
    @endif

    @if ($recentlyViewed->count())
        <h2 class="font-serif text-2xl font-semibold text-neutral-900 dark:text-white mt-20 mb-8">Recently Viewed</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-x-6 gap-y-8">
            @foreach ($recentlyViewed as $r)
                @include('shop.partials.product-card', ['product' => $r])
            @endforeach
        </div>
    @endif
@endsection

@push('scripts')
@endpush
