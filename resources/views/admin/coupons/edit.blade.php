@extends('layouts.shop')
@section('title', 'Edit Coupon')
@section('breadcrumbs')
    <a href="{{ route('admin.dashboard') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Admin</a> /
    <a href="{{ route('admin.coupons.index') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Coupons</a> / {{ $coupon->code }}
@endsection

@section('content')
    @include('admin.partials.nav')

    <h1 class="font-serif text-3xl font-semibold text-neutral-900 dark:text-white mb-8">Edit Coupon</h1>

    <form action="{{ route('admin.coupons.update', $coupon) }}" method="POST" class="max-w-lg space-y-5">
        @csrf @method('PUT')
        @include('admin.coupons.form')

        <label class="flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1" @checked($coupon->is_active)>
            <span class="text-sm">Active</span>
        </label>

        <button class="bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 px-8 py-3 text-xs tracking-widest uppercase hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors">
            Update Coupon
        </button>
    </form>
@endsection
