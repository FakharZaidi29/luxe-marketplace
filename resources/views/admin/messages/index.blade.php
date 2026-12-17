@extends('layouts.shop')
@section('title', 'Contact Messages')
@section('breadcrumbs')
    <a href="{{ route('admin.dashboard') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Admin</a> / Messages
@endsection

@section('content')
    @include('admin.partials.nav')

    <h1 class="font-serif text-3xl font-semibold text-neutral-900 dark:text-white mb-8">Contact Messages</h1>

    @if ($messages->isEmpty())
        <p class="text-neutral-500 dark:text-neutral-400">No messages yet.</p>
    @else
        <div class="border border-neutral-200 dark:border-neutral-800 divide-y divide-neutral-100 dark:divide-neutral-800">
            @foreach ($messages as $message)
                <a href="{{ route('admin.messages.show', $message) }}" class="flex items-center justify-between p-4 hover:bg-neutral-50 dark:hover:bg-neutral-900 transition-colors">
                    <div>
                        <div class="flex items-center gap-2">
                            @unless ($message->is_read)
                                <span class="w-2 h-2 rounded-full bg-gold-500"></span>
                            @endunless
                            <span class="font-medium text-neutral-900 dark:text-white text-sm">{{ $message->name }}</span>
                            <span class="text-neutral-400 dark:text-neutral-500 text-xs">{{ $message->email }}</span>
                        </div>
                        <p class="text-sm text-neutral-500 dark:text-neutral-400 mt-1">{{ $message->subject ?: Str::limit($message->message, 60) }}</p>
                    </div>
                    <span class="text-xs text-neutral-400 dark:text-neutral-500">{{ $message->created_at->format('d M Y') }}</span>
                </a>
            @endforeach
        </div>
        <div class="mt-6">{{ $messages->links() }}</div>
    @endif
@endsection
