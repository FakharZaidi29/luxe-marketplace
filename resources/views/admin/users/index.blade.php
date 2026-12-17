@extends('layouts.shop')
@section('title', 'Users')
@section('breadcrumbs')
    <a href="{{ route('admin.dashboard') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Admin</a> / Users
@endsection

@section('content')
    @include('admin.partials.nav')

    <h1 class="font-serif text-3xl font-semibold text-neutral-900 dark:text-white mb-8">Users</h1>

    <div class="border border-neutral-200 dark:border-neutral-800 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-neutral-50 dark:bg-neutral-900 text-left text-neutral-500 dark:text-neutral-400 text-xs uppercase tracking-wide">
                <tr><th class="p-3">Name</th><th class="p-3">Email</th><th class="p-3">Role</th><th class="p-3">Joined</th><th class="p-3">Change Role</th></tr>
            </thead>
            <tbody class="divide-y divide-neutral-100 dark:divide-neutral-800">
                @foreach ($users as $u)
                    <tr>
                        <td class="p-3">{{ $u->name }}</td>
                        <td class="p-3">{{ $u->email }}</td>
                        <td class="p-3">
                            <span class="px-2 py-1 text-[11px] tracking-wide uppercase
                                @switch($u->role)
                                    @case('super_admin') bg-gold-50 text-gold-700 dark:bg-gold-900/30 dark:text-gold-400 @break
                                    @case('admin') bg-purple-50 text-purple-700 dark:bg-purple-900/30 dark:text-purple-300 @break
                                    @case('seller') bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300 @break
                                    @default bg-neutral-100 text-neutral-600 dark:bg-neutral-800 dark:text-neutral-300
                                @endswitch
                            ">{{ $u->role === 'super_admin' ? 'Super Admin' : ucfirst($u->role) }}</span>
                        </td>
                        <td class="p-3 text-neutral-500 dark:text-neutral-400">{{ $u->created_at->format('d M Y') }}</td>
                        <td class="p-3">
                            @if (auth()->user()->isSuperAdmin() || !$u->isAdmin())
                                <form action="{{ route('admin.users.role', $u) }}" method="POST" class="flex items-center gap-2">
                                    @csrf @method('PATCH')
                                    <select name="role" class="border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 text-xs">
                                        @php
                                            $options = auth()->user()->isSuperAdmin()
                                                ? ['buyer', 'seller', 'admin', 'super_admin']
                                                : ['buyer', 'seller'];
                                        @endphp
                                        @foreach ($options as $r)
                                            <option value="{{ $r }}" @selected($u->role === $r)>{{ $r === 'super_admin' ? 'Super Admin' : ucfirst($r) }}</option>
                                        @endforeach
                                    </select>
                                    <button class="text-gold-600 dark:text-gold-400 text-[11px] tracking-widest uppercase">Update</button>
                                </form>
                            @else
                                <span class="text-neutral-400 dark:text-neutral-600 text-xs italic">Super admin only</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
