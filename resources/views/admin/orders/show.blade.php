@extends('layouts.shop')
@section('title', 'Order '.$order->order_number)
@section('breadcrumbs')
    <a href="{{ route('admin.dashboard') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Admin</a> /
    <a href="{{ route('admin.orders.index') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Orders</a> / {{ $order->order_number }}
@endsection

@section('content')
    @include('admin.partials.nav')

    <h1 class="text-2xl font-bold mb-6">Order {{ $order->order_number }}</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-2 bg-white rounded-2xl shadow-md p-6 dark:bg-gray-800">
            <h2 class="font-semibold mb-4">Items</h2>
            <div class="divide-y text-sm">
                @foreach ($order->items as $item)
                    <div class="py-2 flex justify-between">
                        <span>{{ $item->product_name }} × {{ $item->quantity }}</span>
                        <span>${{ number_format($item->price * $item->quantity, 2) }}</span>
                    </div>
                @endforeach
            </div>
            <div class="border-t mt-4 pt-4 flex justify-between font-bold">
                <span>Total</span><span>${{ number_format($order->total, 2) }}</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-6 text-sm space-y-2 dark:bg-gray-800">
            <h2 class="font-semibold mb-2">Customer</h2>
            <p>{{ $order->name }}</p>
            <p>{{ $order->email }}</p>
            <p>{{ $order->phone }}</p>
            <p>{{ $order->address }}, {{ $order->city }}</p>
            <p class="text-gray-400 dark:text-gray-500">Payment: {{ strtoupper($order->payment_method) }}</p>

            <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="mt-4">
                @csrf @method('PATCH')
                <label class="block text-xs text-gray-400 mb-1 dark:text-gray-500">Status</label>
                <select name="status" class="w-full border-gray-300 rounded-md text-sm mb-2 dark:border-gray-600">
                    @foreach (['pending','processing','shipped','delivered','cancelled'] as $s)
                        <option value="{{ $s }}" @selected($order->status === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button class="w-full text-white py-2 rounded-none text-sm bg-neutral-900 dark:bg-white dark:text-neutral-900 hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors tracking-widest uppercase">Update Status</button>
            </form>
        </div>
    </div>
@endsection
