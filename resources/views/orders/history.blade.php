@extends('layouts.shop')
@section('title', 'My Orders')
@section('breadcrumbs')
    <a href="{{ route('home') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Home</a> / My Orders
@endsection

@section('content')
    <h1 class="font-serif text-3xl font-semibold text-neutral-900 dark:text-white mb-10">My Orders</h1>

    @if (session('success'))
        <div class="mb-6 border border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-900 dark:bg-emerald-900/30 dark:text-emerald-400 px-4 py-3 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if ($orders->isEmpty())
        <p class="text-neutral-500 dark:text-neutral-400">You haven't placed any orders yet. <a href="{{ route('shop.index') }}" class="text-gold-600 dark:text-gold-400 border-b border-gold-500">Start shopping</a>.</p>
    @else
        <div class="space-y-6">
            @foreach ($orders as $order)
                <div class="border border-neutral-200 dark:border-neutral-800 p-6">
                    <div class="flex flex-wrap justify-between items-center mb-4">
                        <div>
                            <div class="font-mono text-sm text-neutral-900 dark:text-white">{{ $order->order_number }}</div>
                            <div class="text-xs text-neutral-400 dark:text-neutral-500 mt-1">{{ $order->created_at->format('d M Y, h:i A') }}</div>
                        </div>
                        <div class="text-right">
                            <span class="inline-block px-3 py-1 text-[11px] tracking-wide uppercase
                                @switch($order->status)
                                    @case('delivered') bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400 @break
                                    @case('cancelled') bg-red-50 text-red-700 dark:bg-red-900/30 dark:text-red-400 @break
                                    @case('shipped') bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400 @break
                                    @default bg-gold-50 text-gold-700 dark:bg-gold-900/30 dark:text-gold-400
                                @endswitch
                            ">{{ ucfirst($order->status) }}</span>
                            <div class="font-serif text-lg mt-1 text-neutral-900 dark:text-white">${{ number_format($order->total, 2) }}</div>
                        </div>
                    </div>

                    <div class="text-sm text-neutral-500 dark:text-neutral-400 divide-y divide-neutral-100 dark:divide-neutral-800">
                        @foreach ($order->items as $item)
                            <div class="py-2 flex justify-between">
                                <span>{{ $item->product_name }} × {{ $item->quantity }}</span>
                                <span>${{ number_format($item->price * $item->quantity, 2) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 flex justify-end items-center gap-6">
                        @if ($order->status === 'pending')
                            <form method="POST" action="{{ route('orders.cancel', $order) }}"
                                  onsubmit="return confirm('Cancel this order?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="text-xs tracking-widest uppercase text-red-600 dark:text-red-400 border-b border-red-500">
                                    Cancel Order
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('orders.invoice', $order) }}" target="_blank"
                           class="text-xs tracking-widest uppercase text-gold-600 dark:text-gold-400 border-b border-gold-500">
                            View / Download Invoice
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
