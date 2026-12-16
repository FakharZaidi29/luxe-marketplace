@extends('layouts.shop')
@section('title', 'Order Placed')

@section('content')
    <div class="border border-neutral-200 dark:border-neutral-800 p-14 text-center max-w-lg mx-auto">
        <div class="w-12 h-px bg-gold-500 mx-auto mb-6"></div>
        <h1 class="font-serif text-3xl font-semibold text-neutral-900 dark:text-white mb-3">Thank You</h1>
        <p class="text-neutral-400 dark:text-neutral-500 text-sm mb-5">Your order number is</p>
        <p class="text-lg font-mono text-gold-600 dark:text-gold-400 mb-6">{{ $order->order_number }}</p>
        <p class="text-neutral-500 dark:text-neutral-400 mb-10 text-sm">Payment method: {{ strtoupper($order->payment_method) }} &middot; Total: ${{ number_format($order->total, 2) }}</p>

        <div class="flex justify-center gap-4">
            <a href="{{ route('orders.history') }}" class="text-white dark:text-neutral-900 px-6 py-3 bg-neutral-900 dark:bg-white hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors text-xs tracking-widest uppercase">View My Orders</a>
            <a href="{{ route('shop.index') }}" class="border border-neutral-900 dark:border-neutral-200 text-neutral-900 dark:text-neutral-100 px-6 py-3 text-xs tracking-widest uppercase hover:bg-neutral-900 hover:text-white dark:hover:bg-white dark:hover:text-neutral-900 transition-colors">Continue Shopping</a>
        </div>
    </div>
@endsection
