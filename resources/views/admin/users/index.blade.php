@extends('layouts.shop')
@section('title', 'Users')
@section('breadcrumbs')
    <a href="{{ route('admin.dashboard') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Admin</a> / Users
@endsection

@section('content')
    <h1 class="text-2xl font-bold mb-6">Users</h1>

    <div class="bg-white rounded-2xl shadow-md overflow-x-auto dark:bg-gray-800">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-500 dark:bg-gray-900 dark:text-gray-400">
                <tr><th class="p-3">Name</th><th class="p-3">Email</th><th class="p-3">Role</th><th class="p-3">Joined</th><th class="p-3">Change Role</th></tr>
            </thead>
            <tbody class="divide-y">
                @foreach ($users as $u)
                    <tr>
                        <td class="p-3">{{ $u->name }}</td>
                        <td class="p-3">{{ $u->email }}</td>
                        <td class="p-3">
                            <span class="px-2 py-1 rounded-full text-xs
                                @switch($u->role)
                                    @case('admin') bg-purple-100 text-purple-700 @break
                                    @case('seller') bg-blue-100 text-blue-700 @break
                                    @default bg-gray-100 text-gray-600
                                @endswitch
                             dark:bg-gray-700 dark:text-gray-300">{{ ucfirst($u->role) }}</span>
                        </td>
                        <td class="p-3">{{ $u->created_at->format('d M Y') }}</td>
                        <td class="p-3">
                            <form action="{{ route('admin.users.role', $u) }}" method="POST" class="flex items-center gap-2">
                                @csrf @method('PATCH')
                                <select name="role" class="border-gray-300 rounded-md text-xs dark:border-gray-600">
                                    @foreach (['buyer','seller','admin'] as $r)
                                        <option value="{{ $r }}" @selected($u->role === $r)>{{ ucfirst($r) }}</option>
                                    @endforeach
                                </select>
                                <button class="text-gold-600 dark:text-gold-400 text-xs">Update</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
