@extends('layouts.shop')
@section('title', 'Analytics')
@section('breadcrumbs')
    <a href="{{ route('admin.dashboard') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Admin</a> / Analytics
@endsection

@section('content')
    @include('admin.partials.nav')

    <h1 class="font-serif text-3xl font-semibold text-neutral-900 dark:text-white mb-8">Analytics</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="lg:col-span-2 border border-neutral-200 dark:border-neutral-800 p-5">
            <h2 class="text-sm tracking-widest uppercase text-neutral-500 dark:text-neutral-400 mb-4">Revenue — Last 14 Days</h2>
            <canvas id="revenueChart" height="110"></canvas>
        </div>

        <div class="border border-neutral-200 dark:border-neutral-800 p-5">
            <h2 class="text-sm tracking-widest uppercase text-neutral-500 dark:text-neutral-400 mb-4">Order Status</h2>
            <canvas id="statusChart" height="220"></canvas>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="border border-neutral-200 dark:border-neutral-800 p-5">
            <h2 class="text-sm tracking-widest uppercase text-neutral-500 dark:text-neutral-400 mb-4">Top 5 Selling Products</h2>
            <canvas id="productsChart" height="200"></canvas>
        </div>

        <div class="border border-neutral-200 dark:border-neutral-800 p-5">
            <h2 class="text-sm tracking-widest uppercase text-neutral-500 dark:text-neutral-400 mb-4">Revenue by Category</h2>
            <canvas id="categoryChart" height="200"></canvas>
        </div>
    </div>

    <div class="border border-neutral-200 dark:border-neutral-800 p-5 mb-8">
        <h2 class="text-sm tracking-widest uppercase text-neutral-500 dark:text-neutral-400 mb-4">Top 5 Sellers by Revenue</h2>
        <table class="w-full text-sm">
            <thead class="text-left text-neutral-500 dark:text-neutral-400 text-xs uppercase tracking-wide">
                <tr><th class="p-2">Seller</th><th class="p-2">Items Sold</th><th class="p-2">Revenue</th></tr>
            </thead>
            <tbody class="divide-y divide-neutral-100 dark:divide-neutral-800">
                @forelse ($topSellers as $seller)
                    <tr>
                        <td class="p-2">{{ $seller->seller_name }}</td>
                        <td class="p-2">{{ $seller->items_sold }}</td>
                        <td class="p-2 font-medium">Rs. {{ number_format($seller->revenue, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="p-2 text-neutral-400">No sales yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
    <script>
        const goldAccent = '#b8860b';
        const palette = ['#b8860b', '#404040', '#8a8a8a', '#d1a954', '#262626', '#c9c9c9'];
        const gridColor = document.documentElement.classList.contains('dark') ? '#2a2a2a' : '#e5e5e5';
        const textColor = document.documentElement.classList.contains('dark') ? '#a3a3a3' : '#525252';

        new Chart(document.getElementById('revenueChart'), {
            type: 'line',
            data: {
                labels: @json($revenueLabels),
                datasets: [{
                    label: 'Revenue (Rs.)',
                    data: @json($revenueData),
                    borderColor: goldAccent,
                    backgroundColor: 'rgba(184,134,11,0.1)',
                    tension: 0.3,
                    fill: true,
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { color: gridColor }, ticks: { color: textColor } },
                    y: { grid: { color: gridColor }, ticks: { color: textColor } },
                }
            }
        });

        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: @json($statusCounts->keys()->map(fn($s) => ucfirst($s))),
                datasets: [{ data: @json($statusCounts->values()), backgroundColor: palette }]
            },
            options: { plugins: { legend: { position: 'bottom', labels: { color: textColor } } } }
        });

        new Chart(document.getElementById('productsChart'), {
            type: 'bar',
            data: {
                labels: @json($topProducts->pluck('product_name')),
                datasets: [{ label: 'Units Sold', data: @json($topProducts->pluck('total_qty')), backgroundColor: goldAccent }]
            },
            options: {
                indexAxis: 'y',
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { color: gridColor }, ticks: { color: textColor } },
                    y: { grid: { display: false }, ticks: { color: textColor } },
                }
            }
        });

        new Chart(document.getElementById('categoryChart'), {
            type: 'pie',
            data: {
                labels: @json($categoryRevenue->pluck('category')),
                datasets: [{ data: @json($categoryRevenue->pluck('revenue')), backgroundColor: palette }]
            },
            options: { plugins: { legend: { position: 'bottom', labels: { color: textColor } } } }
        });
    </script>
@endsection
