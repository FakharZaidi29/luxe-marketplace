@extends('layouts.shop')
@section('title', 'Returns & Refunds')
@section('breadcrumbs')
    <a href="{{ route('home') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Home</a> / Returns &amp; Refunds
@endsection

@section('content')
    <div class="max-w-3xl">
        <p class="text-gold-600 dark:text-gold-400 text-xs tracking-[0.3em] uppercase mb-4">Customer Care</p>
        <h1 class="font-serif text-4xl font-semibold text-neutral-900 dark:text-white mb-10">Returns &amp; Refunds</h1>

        <div class="prose-sm text-neutral-600 dark:text-neutral-300 leading-relaxed space-y-6">
            <section>
                <h2 class="font-serif text-xl text-neutral-900 dark:text-white mb-2">7-Day Return Window</h2>
                <p>If you're not satisfied with your purchase, you may request a return within 7 days of delivery. Items must be unused, in original packaging, and accompanied by the order number.</p>
            </section>
            <section>
                <h2 class="font-serif text-xl text-neutral-900 dark:text-white mb-2">How to Start a Return</h2>
                <p>Visit <a href="{{ route('orders.history') }}" class="text-gold-600 dark:text-gold-400 border-b border-gold-500">My Orders</a>, find the relevant order, and contact us with the order number and reason for return via the <a href="{{ route('contact') }}" class="text-gold-600 dark:text-gold-400 border-b border-gold-500">Contact page</a>. Our team will confirm the return and provide next steps.</p>
            </section>
            <section>
                <h2 class="font-serif text-xl text-neutral-900 dark:text-white mb-2">Refunds</h2>
                <p>Once a returned item is received and inspected by the seller, a refund is issued to your original payment method (or adjusted for cash-on-delivery orders). Refunds are typically processed within 5–7 business days.</p>
            </section>
            <section>
                <h2 class="font-serif text-xl text-neutral-900 dark:text-white mb-2">Non-Returnable Items</h2>
                <p>Personalized items, intimate apparel, and items marked "Final Sale" are not eligible for return unless defective.</p>
            </section>
            <section>
                <h2 class="font-serif text-xl text-neutral-900 dark:text-white mb-2">Damaged or Incorrect Items</h2>
                <p>If you received a damaged, defective, or incorrect item, contact us within 48 hours of delivery with photos, and we'll arrange a replacement or full refund at no extra cost.</p>
            </section>
        </div>
    </div>
@endsection
