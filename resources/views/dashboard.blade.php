@extends('layouts.shop')
@section('title', 'Dashboard')
@section('breadcrumbs')
    <a href="{{ route('home') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Home</a> / Dashboard
@endsection

@section('content')
    <h1 class="font-serif text-3xl font-semibold text-neutral-900 dark:text-white mb-2">
        Welcome back, {{ auth()->user()->name }}!
    </h1>
    <p class="text-sm text-neutral-500 dark:text-neutral-400 mb-10">
        You're signed in as a <span class="text-neutral-900 dark:text-white font-medium">{{ ucfirst(auth()->user()->role) }}</span>.
    </p>

    <div class="flex flex-wrap gap-4">
        <a href="{{ route('shop.index') }}"
           class="inline-block px-6 py-2.5 bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 text-xs tracking-widest uppercase hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors">
            Browse Shop
        </a>
        <a href="{{ route('orders.history') }}"
           class="inline-block px-6 py-2.5 border border-neutral-900 dark:border-neutral-200 text-neutral-900 dark:text-neutral-100 text-xs tracking-widest uppercase hover:bg-neutral-900 hover:text-white dark:hover:bg-white dark:hover:text-neutral-900 transition-colors">
            My Orders
        </a>
        <a href="{{ route('profile.edit') }}"
           class="inline-block px-6 py-2.5 border border-neutral-900 dark:border-neutral-200 text-neutral-900 dark:text-neutral-100 text-xs tracking-widest uppercase hover:bg-neutral-900 hover:text-white dark:hover:bg-white dark:hover:text-neutral-900 transition-colors">
            Account Settings
        </a>
    </div>
@endsection
