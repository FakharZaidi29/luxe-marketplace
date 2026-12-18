@extends('layouts.shop')
@section('title', 'Reviews')
@section('breadcrumbs')
 <a href="{{ route('admin.dashboard') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Admin</a> / Reviews
@endsection

@section('content')
 @include('admin.partials.nav')

 <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
 <h1 class="font-serif text-3xl font-semibold text-neutral-900 dark:text-white">
 Reviews
 @if ($pendingCount > 0)
 <span class="text-base font-sans text-gold-600 dark:text-gold-400">({{ $pendingCount }} pending)</span>
 @endif
 </h1>

 <div class="flex gap-1 text-xs tracking-widest uppercase">
 @foreach (['' => 'All', 'pending' => 'Pending', 'approved' => 'Approved'] as $value => $label)
 <a href="{{ route('admin.reviews.index', $value ? ['status' => $value] : []) }}"
 class="px-4 py-2 border-b-2 {{ request('status', '') === $value ? 'border-gold-500 text-neutral-900 dark:text-white' : 'border-transparent text-neutral-400 dark:text-neutral-500 hover:text-neutral-700 dark:hover:text-neutral-200' }}">
 {{ $label }}
 </a>
 @endforeach
 </div>
 </div>

 <div class="border border-neutral-200 dark:border-neutral-800 divide-y divide-neutral-100 dark:divide-neutral-800">
 @forelse ($reviews as $review)
 <div class="p-4 flex items-start justify-between gap-4">
 <div>
 <div class="flex items-center gap-2 mb-1">
 <span class="font-medium text-neutral-900 dark:text-white text-sm">{{ $review->user->name ?? 'Deleted user' }}</span>
 <span class="text-gold-600 dark:text-gold-400 text-xs">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
 @if ($review->is_approved)
 <span class="text-[10px] tracking-widest uppercase text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-900/30 px-2 py-0.5">Approved</span>
 @else
 <span class="text-[10px] tracking-widest uppercase text-gold-600 dark:text-gold-400 border border-gold-500 px-2 py-0.5">Pending</span>
 @endif
 </div>
 <a href="{{ $review->product ? route('product.show', $review->product->slug) : '#' }}" class="text-xs text-neutral-500 dark:text-neutral-400 hover:text-gold-600 dark:hover:text-gold-400">
 on {{ $review->product->name ?? 'Deleted product' }}
 </a>
 @if ($review->comment)
 <p class="text-sm text-neutral-600 dark:text-neutral-300 mt-2">{{ $review->comment }}</p>
 @endif
 <p class="text-xs text-neutral-400 dark:text-neutral-500 mt-2">{{ $review->created_at->format('d M Y') }}</p>
 </div>
 <div class="flex items-center gap-4 whitespace-nowrap">
 @unless ($review->is_approved)
 <form action="{{ route('admin.reviews.approve', $review) }}" method="POST">
 @csrf @method('PATCH')
 <button class="text-emerald-600 dark:text-emerald-400 text-xs uppercase tracking-wide">Approve</button>
 </form>
 @endunless
 <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" onsubmit="return confirm('Delete this review?')">
 @csrf @method('DELETE')
 <button class="text-red-600 dark:text-red-400 text-xs uppercase tracking-wide">Delete</button>
 </form>
 </div>
 </div>
 @empty
 <p class="p-6 text-center text-neutral-400 dark:text-neutral-500">No reviews yet.</p>
 @endforelse
 </div>
 <div class="mt-6">{{ $reviews->links() }}</div>
@endsection
