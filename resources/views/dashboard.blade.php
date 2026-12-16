<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight dark:text-gray-100">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg p-6 dark:bg-gray-800">
                <h3 class="text-lg font-semibold mb-2">Welcome back, {{ auth()->user()->name }}!</h3>
                <p class="text-gray-500 mb-6 dark:text-gray-400">You're signed in as a <b>{{ ucfirst(auth()->user()->role) }}</b>.</p>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('shop.index') }}" class="text-white px-4 py-2 rounded-none text-sm bg-neutral-900 dark:bg-white dark:text-neutral-900 hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors tracking-widest uppercase">Browse Shop</a>
                    <a href="{{ route('orders.history') }}" class="border px-4 py-2 rounded-md text-sm">My Orders</a>
                    <a href="{{ route('profile.edit') }}" class="border px-4 py-2 rounded-md text-sm">Account Settings</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
