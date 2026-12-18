@extends('layouts.shop')
@section('title', 'Admin Dashboard')
@section('breadcrumbs')
 <a href="{{ route('home') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Home</a> / Admin
@endsection

@section('content')
 @include('admin.partials.nav')

 <h1 class="font-serif text-3xl font-semibold text-neutral-900 dark:text-white mb-8">Admin Dashboard</h1>

 <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-10">
 <div class="border border-neutral-200 dark:border-neutral-800 p-5">
 <div class="text-neutral-400 text-sm dark:text-neutral-500">Total Users</div>
 <div class="font-serif text-2xl font-semibold text-neutral-900 dark:text-white">{{ $stats['total_users'] }}</div>
 </div>
 <div class="border border-neutral-200 dark:border-neutral-800 p-5">
 <div class="text-neutral-400 text-sm dark:text-neutral-500">Sellers</div>
 <div class="font-serif text-2xl font-semibold text-neutral-900 dark:text-white">{{ $stats['total_sellers'] }}</div>
 </div>
 <div class="border border-neutral-200 dark:border-neutral-800 p-5">
 <div class="text-neutral-400 text-sm dark:text-neutral-500">Buyers</div>
 <div class="font-serif text-2xl font-semibold text-neutral-900 dark:text-white">{{ $stats['total_buyers'] }}</div>
 </div>
 <div class="border border-neutral-200 dark:border-neutral-800 p-5">
 <div class="text-neutral-400 text-sm dark:text-neutral-500">Products</div>
 <div class="font-serif text-2xl font-semibold text-neutral-900 dark:text-white">{{ $stats['total_products'] }}</div>
 </div>
 <div class="border border-neutral-200 dark:border-neutral-800 p-5">
 <div class="text-neutral-400 text-sm dark:text-neutral-500">Orders</div>
 <div class="font-serif text-2xl font-semibold text-neutral-900 dark:text-white">{{ $stats['total_orders'] }}</div>
 </div>
 <div class="border border-neutral-200 dark:border-neutral-800 p-5">
 <div class="text-neutral-400 text-sm dark:text-neutral-500">Revenue</div>
 <div class="font-serif text-2xl font-semibold text-neutral-900 dark:text-white">${{ number_format($stats['total_revenue'], 2) }}</div>
 </div>
 </div>

 <div class="flex flex-wrap gap-3 mb-10">
 <a href="{{ route('admin.categories.index') }}" class="bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 px-4 py-2 text-xs tracking-widest uppercase hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors">Manage Categories</a>
 <a href="{{ route('admin.products.index') }}" class="bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 px-4 py-2 text-xs tracking-widest uppercase hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors">Manage Products</a>
 <a href="{{ route('admin.orders.index') }}" class="bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 px-4 py-2 text-xs tracking-widest uppercase hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors">Manage Orders</a>
 <a href="{{ route('admin.users.index') }}" class="bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 px-4 py-2 text-xs tracking-widest uppercase hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors">Manage Users</a>
 <a href="{{ route('admin.messages.index') }}" class="bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 px-4 py-2 text-xs tracking-widest uppercase hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors">
 Messages
 @php $unread = \App\Models\ContactMessage::where('is_read', false)->count(); @endphp
 @if ($unread)
 <span class="bg-gold-500 text-neutral-900 text-xs px-1.5 py-0.5 rounded-full ml-1">{{ $unread }}</span>
 @endif
 </a>
 </div>

 @if ($lowStockProducts->count())
 <h2 class="text-xl font-bold mb-4 flex items-center gap-2">
 Low Stock Alert
 <span class="bg-red-600 text-white text-xs px-2 py-0.5 rounded-full">{{ $lowStockProducts->count() }}</span>
 </h2>
 <div class="border border-neutral-200 dark:border-neutral-800 divide-y mb-10">
 @foreach ($lowStockProducts as $p)
 <a href="{{ route('admin.products.index') }}" class="flex justify-between p-4 text-sm hover:bg-neutral-50 dark:hover:bg-neutral-800">
 <span>{{ $p->name }} <span class="text-neutral-400 dark:text-neutral-500">— {{ $p->seller->shop_name ?? $p->seller->name }}</span></span>
 <span class="{{ $p->stock == 0 ? 'text-red-600' : 'text-gold-600 dark:text-gold-400' }} font-medium">
 {{ $p->stock == 0 ? 'Out of stock' : $p->stock.' left' }}
 </span>
 </a>
 @endforeach
 </div>
 @endif

 <h2 class="text-xl font-bold mb-4">Recent Orders</h2>
 <div class="border border-neutral-200 dark:border-neutral-800 divide-y">
 @forelse ($recentOrders as $order)
 <div class="flex justify-between p-4 text-sm">
 <span>{{ $order->order_number }} — {{ $order->user->name ?? 'Guest' }}</span>
 <span>${{ number_format($order->total, 2) }} · {{ ucfirst($order->status) }}</span>
 </div>
 @empty
 <div class="p-4 text-neutral-400 text-sm dark:text-neutral-500">No orders yet.</div>
 @endforelse
 </div>
@endsection
