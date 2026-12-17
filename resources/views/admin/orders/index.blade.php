@extends('layouts.shop')
@section('title', 'All Orders')
@section('breadcrumbs')
    <a href="{{ route('admin.dashboard') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Admin</a> / Orders
@endsection

@section('content')
    @include('admin.partials.nav')

    <h1 class="text-2xl font-bold mb-6">All Orders</h1>

    <div class="bg-white rounded-2xl shadow-md overflow-x-auto dark:bg-gray-800">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-500 dark:bg-gray-900 dark:text-gray-400">
                <tr><th class="p-3">Order #</th><th class="p-3">Customer</th><th class="p-3">Total</th><th class="p-3">Status</th><th class="p-3">Date</th><th class="p-3">Actions</th></tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($orders as $order)
                    <tr>
                        <td class="p-3 font-mono">{{ $order->order_number }}</td>
                        <td class="p-3">{{ $order->user->name ?? $order->name }}</td>
                        <td class="p-3">${{ number_format($order->total, 2) }}</td>
                        <td class="p-3">{{ ucfirst($order->status) }}</td>
                        <td class="p-3">{{ $order->created_at->format('d M Y') }}</td>
                        <td class="p-3"><a href="{{ route('admin.orders.show', $order) }}" class="text-gold-600 dark:text-gold-400">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-6 text-center text-gray-400 dark:text-gray-500">No orders yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
