@extends('layouts.shop')
@section('title', 'Message from '.$message->name)
@section('breadcrumbs')
    <a href="{{ route('admin.dashboard') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Admin</a> /
    <a href="{{ route('admin.messages.index') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Messages</a> /
    {{ $message->name }}
@endsection

@section('content')
    @include('admin.partials.nav')

    <div class="max-w-2xl">
        <h1 class="font-serif text-2xl font-semibold text-neutral-900 dark:text-white mb-1">{{ $message->subject ?: 'No subject' }}</h1>
        <p class="text-sm text-neutral-500 dark:text-neutral-400 mb-1">From {{ $message->name }} &lt;{{ $message->email }}&gt;</p>
        <p class="text-xs text-neutral-400 dark:text-neutral-500 mb-8">{{ $message->created_at->format('d M Y, g:ia') }}</p>

        <div class="border border-neutral-200 dark:border-neutral-800 p-6 text-neutral-700 dark:text-neutral-300 leading-relaxed whitespace-pre-line">
            {{ $message->message }}
        </div>

        <div class="flex items-center gap-4 mt-6">
            <a href="mailto:{{ $message->email }}" class="bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 px-6 py-2.5 text-xs tracking-widest uppercase hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors">
                Reply by Email
            </a>
            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Delete this message?')">
                @csrf @method('DELETE')
                <button class="text-red-600 dark:text-red-400 text-xs tracking-widest uppercase">Delete</button>
            </form>
        </div>
    </div>
@endsection
