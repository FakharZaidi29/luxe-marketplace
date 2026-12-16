@extends('layouts.shop')
@section('title', 'Admin Dashboard')
@section('breadcrumbs')
    <a href="{{ route('home') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Home</a> / Admin
@endsection

@section('content')
    <h1 class="text-2xl font-bold mb-6">Admin Dashboard</h1>

    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-10">
        <div class="bg-white rounded-2xl shadow-md p-5 dark:bg-gray-800">
            <div class="text-gray-400 text-sm dark:text-gray-500">Total Users</div>
            <div class="text-2xl font-bold">{{ $stats['total_users'] }}</div>
        </div>
        <div class="bg-white rounded-2xl shadow-md p-5 dark:bg-gray-800">
            <div class="text-gray-400 text-sm dark:text-gray-500">Sellers</div>
            <div class="text-2xl font-bold">{{ $stats['total_sellers'] }}</div>
        </div>
        <div class="bg-white rounded-2xl shadow-md p-5 dark:bg-gray-800">
            <div class="text-gray-400 text-sm dark:text-gray-500">Buyers</div>
            <div class="text-2xl font-bold">{{ $stats['total_buyers'] }}</div>
        </div>
        <div class="bg-white rounded-2xl shadow-md p-5 dark:bg-gray-800">
            <div class="text-gray-400 text-sm dark:text-gray-500">Products</div>
            <div class="text-2xl font-bold">{{ $stats['total_products'] }}</div>
        </div>
        <div class="bg-white rounded-2xl shadow-md p-5 dark:bg-gray-800">
            <div class="text-gray-400 text-sm dark:text-gray-500">Orders</div>
            <div class="text-2xl font-bold">{{ $stats['total_orders'] }}</div>
        </div>
        <div class="bg-white rounded-2xl shadow-md p-5 dark:bg-gray-800">
            <div class="text-gray-400 text-sm dark:text-gray-500">Revenue</div>
            <div class="text-2xl font-bold">${{ number_format($stats['total_revenue'], 2) }}</div>
        </div>
    </div>

    <div class="flex flex-wrap gap-3 mb-10">
        <a href="{{ route('admin.categories.index') }}" class="bg-gray-800 text-white px-4 py-2 rounded-md text-sm">Manage Categories</a>
        <a href="{{ route('admin.products.index') }}" class="bg-gray-800 text-white px-4 py-2 rounded-md text-sm">Manage Products</a>
        <a href="{{ route('admin.orders.index') }}" class="bg-gray-800 text-white px-4 py-2 rounded-md text-sm">Manage Orders</a>
        <a href="{{ route('admin.users.index') }}" class="bg-gray-800 text-white px-4 py-2 rounded-md text-sm">Manage Users</a>
    </div>

    <h2 class="text-xl font-bold mb-4">Recent Orders</h2>
    <div class="bg-white rounded-2xl shadow-md divide-y dark:bg-gray-800">
        @forelse ($recentOrders as $order)
            <div class="flex justify-between p-4 text-sm">
                <span>{{ $order->order_number }} — {{ $order->user->name ?? 'Guest' }}</span>
                <span>${{ number_format($order->total, 2) }} · {{ ucfirst($order->status) }}</span>
            </div>
        @empty
            <div class="p-4 text-gray-400 text-sm dark:text-gray-500">No orders yet.</div>
        @endforelse
    </div>
@endsection
