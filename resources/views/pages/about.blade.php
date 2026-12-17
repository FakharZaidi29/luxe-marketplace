@extends('layouts.shop')
@section('title', 'About Us')
@section('breadcrumbs')
    <a href="{{ route('home') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Home</a> / About
@endsection

@section('content')
    <div class="max-w-3xl">
        <p class="text-gold-600 dark:text-gold-400 text-xs tracking-[0.3em] uppercase mb-4">Our Story</p>
        <h1 class="font-serif text-4xl font-semibold text-neutral-900 dark:text-white mb-6">About Luxe</h1>

        <p class="text-neutral-600 dark:text-neutral-300 leading-relaxed mb-5">
            Luxe Marketplace brings together a curated community of independent sellers, each
            bringing their own craft and taste to a single, considered storefront. We believe
            that buying something well-made shouldn't mean sifting through endless noise —
            so every piece on Luxe is chosen, listed, and presented with care.
        </p>
        <p class="text-neutral-600 dark:text-neutral-300 leading-relaxed mb-5">
            Whether you're a buyer looking for something special or a seller looking for a home
            for your work, Luxe is built to make that exchange simple, trustworthy, and a little
            bit elegant.
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-8 mt-12">
            <div>
                <div class="font-serif text-3xl text-neutral-900 dark:text-white">100%</div>
                <div class="text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mt-1">Independent Sellers</div>
            </div>
            <div>
                <div class="font-serif text-3xl text-neutral-900 dark:text-white">Curated</div>
                <div class="text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mt-1">Every Listing</div>
            </div>
            <div>
                <div class="font-serif text-3xl text-neutral-900 dark:text-white">Secure</div>
                <div class="text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mt-1">Checkout &amp; Support</div>
            </div>
        </div>
    </div>
@endsection
