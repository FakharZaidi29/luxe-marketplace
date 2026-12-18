@extends('layouts.shop')
@section('title', 'Staff & Permissions')
@section('breadcrumbs')
    <a href="{{ route('admin.dashboard') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Admin</a> / Staff &amp; Permissions
@endsection

@section('content')
    @include('admin.partials.nav')

    <h1 class="font-serif text-3xl font-semibold text-neutral-900 dark:text-white mb-2">Staff &amp; Permissions</h1>
    <p class="text-sm text-neutral-500 dark:text-neutral-400 mb-8">
        Control exactly which admin sections each staff member can access. An account you haven't saved permissions
        for yet keeps full default access &mdash; saving the form below (even with everything checked) switches it
        to a restricted account limited to what's checked.
    </p>

    @if (session('success'))
        <div class="mb-6 px-4 py-3 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if ($staff->isEmpty())
        <p class="text-neutral-500 dark:text-neutral-400">No staff (admin-role) accounts yet &mdash; create one from the Users page by promoting a buyer/seller to "admin".</p>
    @endif

    <div class="space-y-6">
        @foreach ($staff as $member)
            <div class="border border-neutral-200 dark:border-neutral-800 p-5">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <div class="font-medium text-neutral-900 dark:text-white">{{ $member->name }}</div>
                        <div class="text-xs text-neutral-500 dark:text-neutral-400">{{ $member->email }}</div>
                    </div>
                    <span class="px-2 py-1 text-[11px] tracking-wide uppercase
                        {{ $member->permissions === null
                            ? 'bg-neutral-100 text-neutral-600 dark:bg-neutral-800 dark:text-neutral-300'
                            : 'bg-purple-50 text-purple-700 dark:bg-purple-900/30 dark:text-purple-300' }}">
                        {{ $member->permissions === null ? 'Full access (unrestricted)' : 'Restricted' }}
                    </span>
                </div>

                <form action="{{ route('admin.staff.update', $member) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3 mb-4">
                        @foreach ($permissionOptions as $key => $label)
                            <label class="flex items-center gap-2 text-sm text-neutral-700 dark:text-neutral-300">
                                <input type="checkbox" name="permissions[]" value="{{ $key }}"
                                    @checked($member->permissions !== null && in_array($key, $member->permissions, true))
                                    class="rounded border-neutral-300 dark:border-neutral-700 text-gold-600 focus:ring-gold-500">
                                {{ $label }}
                            </label>
                        @endforeach
                    </div>
                    <button type="submit" class="px-4 py-2 bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 text-xs tracking-widest uppercase hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors">
                        Save Permissions
                    </button>
                </form>
            </div>
        @endforeach
    </div>
@endsection
