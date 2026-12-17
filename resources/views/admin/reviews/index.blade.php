@extends('layouts.shop')
@section('title', 'Reviews')
@section('breadcrumbs')
    <a href="{{ route('admin.dashboard') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Admin</a> / Reviews
@endsection

@section('content')
    @include('admin.partials.nav')

    <h1 class="font-serif text-3xl font-semibold text-neutral-900 dark:text-white mb-8">Reviews</h1>

    <div class="border border-neutral-200 dark:border-neutral-800 divide-y divide-neutral-100 dark:divide-neutral-800">
        @forelse ($reviews as $review)
            <div class="p-4 flex items-start justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="font-medium text-neutral-900 dark:text-white text-sm">{{ $review->user->name ?? 'Deleted user' }}</span>
                        <span class="text-gold-600 dark:text-gold-400 text-xs">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
                    </div>
                    <a href="{{ $review->product ? route('product.show', $review->product->slug) : '#' }}" class="text-xs text-neutral-500 dark:text-neutral-400 hover:text-gold-600 dark:hover:text-gold-400">
                        on {{ $review->product->name ?? 'Deleted product' }}
                    </a>
                    @if ($review->comment)
                        <p class="text-sm text-neutral-600 dark:text-neutral-300 mt-2">{{ $review->comment }}</p>
                    @endif
                    <p class="text-xs text-neutral-400 dark:text-neutral-500 mt-2">{{ $review->created_at->format('d M Y') }}</p>
                </div>
                <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" onsubmit="return confirm('Delete this review?')">
                    @csrf @method('DELETE')
                    <button class="text-red-600 dark:text-red-400 text-xs uppercase tracking-wide whitespace-nowrap">Delete</button>
                </form>
            </div>
        @empty
            <p class="p-6 text-center text-neutral-400 dark:text-neutral-500">No reviews yet.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $reviews->links() }}</div>
@endsection
