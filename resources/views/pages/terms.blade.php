@extends('layouts.shop')
@section('title', 'Terms of Service')
@section('breadcrumbs')
    <a href="{{ route('home') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Home</a> / Terms of Service
@endsection

@section('content')
    <div class="max-w-3xl">
        <p class="text-gold-600 dark:text-gold-400 text-xs tracking-[0.3em] uppercase mb-4">Legal</p>
        <h1 class="font-serif text-4xl font-semibold text-neutral-900 dark:text-white mb-2">Terms of Service</h1>
        <p class="text-xs text-neutral-400 dark:text-neutral-500 mb-10">Last updated: {{ now()->format('d M Y') }}</p>

        <div class="prose-sm text-neutral-600 dark:text-neutral-300 leading-relaxed space-y-6">
            <section>
                <h2 class="font-serif text-xl text-neutral-900 dark:text-white mb-2">1. Acceptance of Terms</h2>
                <p>By accessing or using Luxe Marketplace, you agree to be bound by these Terms of Service. If you do not agree, please do not use the site.</p>
            </section>
            <section>
                <h2 class="font-serif text-xl text-neutral-900 dark:text-white mb-2">2. Accounts</h2>
                <p>You are responsible for maintaining the confidentiality of your account credentials and for all activity under your account. You must provide accurate information when registering.</p>
            </section>
            <section>
                <h2 class="font-serif text-xl text-neutral-900 dark:text-white mb-2">3. Marketplace & Sellers</h2>
                <p>Luxe Marketplace connects independent sellers with buyers. Sellers are responsible for the accuracy of their listings, the quality of their products, and fulfilling orders in a timely manner. Luxe Marketplace is not the manufacturer of seller-listed goods.</p>
            </section>
            <section>
                <h2 class="font-serif text-xl text-neutral-900 dark:text-white mb-2">4. Orders & Payment</h2>
                <p>All prices are listed in USD unless otherwise stated. Orders are confirmed once payment (or cash-on-delivery arrangement) is accepted. We reserve the right to cancel orders in cases of suspected fraud or error in pricing/availability.</p>
            </section>
            <section>
                <h2 class="font-serif text-xl text-neutral-900 dark:text-white mb-2">5. Prohibited Conduct</h2>
                <p>You may not use the platform for unlawful purposes, to post false reviews, to infringe on intellectual property, or to interfere with the site's normal operation.</p>
            </section>
            <section>
                <h2 class="font-serif text-xl text-neutral-900 dark:text-white mb-2">6. Limitation of Liability</h2>
                <p>Luxe Marketplace is provided "as is". We are not liable for indirect, incidental, or consequential damages arising from use of the platform, to the fullest extent permitted by law.</p>
            </section>
            <section>
                <h2 class="font-serif text-xl text-neutral-900 dark:text-white mb-2">7. Changes to These Terms</h2>
                <p>We may update these Terms from time to time. Continued use of the site after changes constitutes acceptance of the revised Terms.</p>
            </section>
            <section>
                <h2 class="font-serif text-xl text-neutral-900 dark:text-white mb-2">8. Contact</h2>
                <p>Questions about these Terms? <a href="{{ route('contact') }}" class="text-gold-600 dark:text-gold-400 border-b border-gold-500">Get in touch</a>.</p>
            </section>
        </div>
    </div>
@endsection
