@extends('layouts.shop')
@section('title', 'My Wishlist')
@section('breadcrumbs')
    <a href="{{ route('home') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Home</a> / Wishlist
@endsection

@section('content')
    <h1 class="font-serif text-3xl font-semibold text-neutral-900 dark:text-white mb-10">My Wishlist</h1>

    @if ($items->isEmpty())
        <p class="text-neutral-500 dark:text-neutral-400">
            Nothing saved yet. <a href="{{ route('shop.index') }}" class="text-gold-600 dark:text-gold-400 border-b border-gold-500">Browse the collection</a>.
        </p>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-x-6 gap-y-8">
            @foreach ($items as $item)
                @if ($item->product)
                    @include('shop.partials.product-card', ['product' => $item->product])
                @endif
            @endforeach
        </div>
    @endif
@endsection
