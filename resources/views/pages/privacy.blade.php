@extends('layouts.shop')
@section('title', 'Privacy Policy')
@section('breadcrumbs')
    <a href="{{ route('home') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Home</a> / Privacy Policy
@endsection

@section('content')
    <div class="max-w-3xl">
        <p class="text-gold-600 dark:text-gold-400 text-xs tracking-[0.3em] uppercase mb-4">Legal</p>
        <h1 class="font-serif text-4xl font-semibold text-neutral-900 dark:text-white mb-2">Privacy Policy</h1>
        <p class="text-xs text-neutral-400 dark:text-neutral-500 mb-10">Last updated: {{ now()->format('d M Y') }}</p>

        <div class="prose-sm text-neutral-600 dark:text-neutral-300 leading-relaxed space-y-6">
            <section>
                <h2 class="font-serif text-xl text-neutral-900 dark:text-white mb-2">1. Information We Collect</h2>
                <p>We collect information you provide directly — such as your name, email, shipping address, and order details — as well as basic usage data (pages visited, cart activity) to operate the store.</p>
            </section>
            <section>
                <h2 class="font-serif text-xl text-neutral-900 dark:text-white mb-2">2. How We Use Information</h2>
                <p>We use your information to process orders, communicate order updates, respond to support requests, and improve the shopping experience. We do not sell your personal data to third parties.</p>
            </section>
            <section>
                <h2 class="font-serif text-xl text-neutral-900 dark:text-white mb-2">3. Cookies & Sessions</h2>
                <p>We use session cookies to keep you logged in and to remember items in your shopping bag. These are necessary for the site to function and do not track you across other websites.</p>
            </section>
            <section>
                <h2 class="font-serif text-xl text-neutral-900 dark:text-white mb-2">4. Sharing with Sellers</h2>
                <p>When you place an order, relevant details (name, shipping address, order contents) are shared with the seller fulfilling that order so they can process and ship it.</p>
            </section>
            <section>
                <h2 class="font-serif text-xl text-neutral-900 dark:text-white mb-2">5. Data Security</h2>
                <p>We use industry-standard measures (encrypted connections, hashed passwords) to protect your information. No online system is 100% secure, but we take reasonable steps to safeguard your data.</p>
            </section>
            <section>
                <h2 class="font-serif text-xl text-neutral-900 dark:text-white mb-2">6. Your Rights</h2>
                <p>You may request access to, correction of, or deletion of your personal data at any time by contacting us.</p>
            </section>
            <section>
                <h2 class="font-serif text-xl text-neutral-900 dark:text-white mb-2">7. Contact</h2>
                <p>For privacy questions, <a href="{{ route('contact') }}" class="text-gold-600 dark:text-gold-400 border-b border-gold-500">contact us</a>.</p>
            </section>
        </div>
    </div>
@endsection
