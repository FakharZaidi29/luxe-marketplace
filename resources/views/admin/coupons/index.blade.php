@extends('layouts.shop')
@section('title', 'Coupons')
@section('breadcrumbs')
    <a href="{{ route('admin.dashboard') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Admin</a> / Coupons
@endsection

@section('content')
    @include('admin.partials.nav')

    <div class="flex items-center justify-between mb-8">
        <h1 class="font-serif text-3xl font-semibold text-neutral-900 dark:text-white">Coupons</h1>
        <a href="{{ route('admin.coupons.create') }}" class="bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 px-6 py-2.5 text-xs tracking-widest uppercase hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors">
            New Coupon
        </a>
    </div>

    <div class="border border-neutral-200 dark:border-neutral-800 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-neutral-50 dark:bg-neutral-900 text-left text-neutral-500 dark:text-neutral-400 text-xs uppercase tracking-wide">
                <tr>
                    <th class="p-3">Code</th><th class="p-3">Discount</th><th class="p-3">Min Order</th>
                    <th class="p-3">Used</th><th class="p-3">Expires</th><th class="p-3">Status</th><th class="p-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-100 dark:divide-neutral-800">
                @forelse ($coupons as $coupon)
                    <tr>
                        <td class="p-3 font-medium text-neutral-900 dark:text-white">{{ $coupon->code }}</td>
                        <td class="p-3">{{ $coupon->type === 'percent' ? $coupon->value.'%' : '$'.number_format($coupon->value, 2) }}</td>
                        <td class="p-3">${{ number_format($coupon->min_order_total, 2) }}</td>
                        <td class="p-3">{{ $coupon->used_count }}{{ $coupon->max_uses ? ' / '.$coupon->max_uses : '' }}</td>
                        <td class="p-3">{{ $coupon->expires_at?->format('d M Y') ?? '—' }}</td>
                        <td class="p-3">
                            @if ($coupon->is_active)
                                <span class="text-emerald-700 dark:text-emerald-400 text-xs uppercase">Active</span>
                            @else
                                <span class="text-neutral-400 dark:text-neutral-500 text-xs uppercase">Inactive</span>
                            @endif
                        </td>
                        <td class="p-3 text-right">
                            <a href="{{ route('admin.coupons.edit', $coupon) }}" class="text-gold-600 dark:text-gold-400 text-xs uppercase tracking-wide mr-3">Edit</a>
                            <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST" class="inline" onsubmit="return confirm('Delete this coupon?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 dark:text-red-400 text-xs uppercase tracking-wide">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-6 text-center text-neutral-400 dark:text-neutral-500">No coupons yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $coupons->links() }}</div>
@endsection
