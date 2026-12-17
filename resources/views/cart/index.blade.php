@extends('layouts.shop')
@section('title', 'Your Bag')
@section('breadcrumbs')
    <a href="{{ route('home') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Home</a> / Bag
@endsection

@section('content')
    <h1 class="font-serif text-3xl font-semibold text-neutral-900 dark:text-white mb-10">Your Bag</h1>

    @if (count($items) === 0)
        <p class="text-neutral-500 dark:text-neutral-400">Your bag is empty. <a href="{{ route('shop.index') }}" class="text-gold-600 dark:text-gold-400 border-b border-gold-500">Continue shopping</a>.</p>
    @else
        <div class="divide-y divide-neutral-200 dark:divide-neutral-800 border-t border-b border-neutral-200 dark:border-neutral-800">
            @foreach ($items as $row)
                <div class="flex items-center justify-between py-5">
                    <div class="flex items-center gap-5">
                        <div class="w-20 h-20 bg-neutral-100 dark:bg-neutral-900 overflow-hidden flex items-center justify-center">
                            @if ($row['product']->image)
                                <img src="{{ asset($row['product']->image) }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div>
                            <div class="font-serif text-base text-neutral-900 dark:text-white">{{ $row['product']->name }}</div>
                            <div class="text-sm text-neutral-400 dark:text-neutral-500">${{ number_format($row['product']->price, 2) }}</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-6">
                        <form action="{{ route('cart.update') }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $row['product']->id }}">
                            <input type="number" name="qty" value="{{ $row['qty'] }}" min="0"
                                   class="w-16 border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100 text-sm">
                            <button class="text-[11px] tracking-widest uppercase text-gold-600 dark:text-gold-400">Update</button>
                        </form>

                        <div class="font-medium w-20 text-right text-neutral-900 dark:text-white">${{ number_format($row['subtotal'], 2) }}</div>

                        <form action="{{ route('cart.remove') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $row['product']->id }}">
                            <button class="text-red-500 text-[11px] tracking-widest uppercase">Remove</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex flex-col items-end gap-4 mt-8 max-w-sm ml-auto">
            @if ($coupon)
                <div class="w-full flex items-center justify-between text-sm">
                    <span class="text-emerald-700 dark:text-emerald-400">Coupon "{{ $coupon->code }}" applied</span>
                    <form action="{{ route('coupon.remove') }}" method="POST">
                        @csrf
                        <button class="text-red-500 text-[11px] tracking-widest uppercase">Remove</button>
                    </form>
                </div>
            @else
                <form action="{{ route('coupon.apply') }}" method="POST" class="w-full flex gap-2">
                    @csrf
                    <input type="text" name="code" placeholder="Coupon code" class="flex-1 border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100 text-sm uppercase">
                    <button class="border border-neutral-900 dark:border-neutral-200 px-4 text-[11px] tracking-widest uppercase text-neutral-900 dark:text-neutral-100 hover:bg-neutral-900 hover:text-white dark:hover:bg-white dark:hover:text-neutral-900 transition-colors">Apply</button>
                </form>
            @endif

            <div class="w-full text-sm text-neutral-500 dark:text-neutral-400 space-y-1">
                <div class="flex justify-between"><span>Subtotal</span><span>${{ number_format($total, 2) }}</span></div>
                @if ($discount > 0)
                    <div class="flex justify-between text-emerald-700 dark:text-emerald-400"><span>Discount</span><span>-${{ number_format($discount, 2) }}</span></div>
                @endif
            </div>
            <div class="font-serif text-2xl text-neutral-900 dark:text-white">Total: ${{ number_format($grandTotal, 2) }}</div>

            @auth
                <a href="{{ route('checkout.index') }}" class="text-white px-8 py-3 bg-neutral-900 dark:bg-white dark:text-neutral-900 hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors text-xs tracking-widest uppercase">
                    Proceed to Checkout
                </a>
            @else
                <a href="{{ route('login') }}" class="text-white px-8 py-3 bg-neutral-900 dark:bg-white dark:text-neutral-900 hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors text-xs tracking-widest uppercase">
                    Login to Checkout
                </a>
            @endauth
        </div>
    @endif
@endsection
