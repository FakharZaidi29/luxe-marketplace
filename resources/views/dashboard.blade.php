@extends('layouts.shop')
@section('title', 'Welcome')
@section('breadcrumbs')
    <a href="{{ route('home') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Home</a>
@endsection

@section('content')
    <div class="min-h-[55vh] flex items-center justify-center">
        <div id="welcome-card" class="text-center max-w-md opacity-0 translate-y-3 transition-all duration-700 ease-out">
            <div class="w-12 h-px bg-gold-500 mx-auto mb-6"></div>
            <h1 class="font-serif text-4xl font-semibold text-neutral-900 dark:text-white mb-3">Thank You</h1>
            <p class="text-neutral-500 dark:text-neutral-400 text-sm mb-1">
                You're signed in as <span class="text-neutral-900 dark:text-white font-medium">{{ auth()->user()->name }}</span>
            </p>
            <p class="text-neutral-400 dark:text-neutral-500 text-sm mb-10">
                Taking you to the home page&hellip;
            </p>

            <div class="w-40 h-px bg-neutral-200 dark:bg-neutral-800 mx-auto mb-10 overflow-hidden">
                <div id="welcome-progress" class="h-px bg-gold-500 w-0 transition-all ease-linear" style="transition-duration: 1800ms;"></div>
            </div>

            <a href="{{ route('home') }}"
               class="inline-block px-8 py-3 bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 text-xs tracking-widest uppercase hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors">
                Continue Now
            </a>
        </div>
    </div>

    <script>
        requestAnimationFrame(() => {
            const card = document.getElementById('welcome-card');
            const bar = document.getElementById('welcome-progress');
            card.classList.remove('opacity-0', 'translate-y-3');
            requestAnimationFrame(() => { bar.style.width = '100%'; });
        });

        setTimeout(() => {
            window.location.href = @json(route('home'));
        }, 2000);
    </script>
@endsection
