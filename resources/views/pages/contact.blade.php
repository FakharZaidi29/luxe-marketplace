@extends('layouts.shop')
@section('title', 'Contact Us')
@section('breadcrumbs')
    <a href="{{ route('home') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Home</a> / Contact
@endsection

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 gap-14">
        <div>
            <p class="text-gold-600 dark:text-gold-400 text-xs tracking-[0.3em] uppercase mb-4">Get In Touch</p>
            <h1 class="font-serif text-4xl font-semibold text-neutral-900 dark:text-white mb-6">Contact Us</h1>
            <p class="text-neutral-600 dark:text-neutral-300 leading-relaxed mb-8">
                Questions about an order, a listing, or just want to say hello? Send us a message
                and our team will get back to you shortly.
            </p>
            <div class="space-y-3 text-sm text-neutral-500 dark:text-neutral-400">
                <div>Email: <span class="text-neutral-900 dark:text-white">support@luxe.com</span></div>
                <div>Hours: <span class="text-neutral-900 dark:text-white">Mon – Sat, 9am – 6pm</span></div>
            </div>
        </div>

        <form action="{{ route('contact.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-2">Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full border-0 border-b border-neutral-300 dark:border-neutral-700 bg-transparent focus:ring-0 focus:border-gold-500 px-0 py-2">
            </div>
            <div>
                <label class="block text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full border-0 border-b border-neutral-300 dark:border-neutral-700 bg-transparent focus:ring-0 focus:border-gold-500 px-0 py-2">
            </div>
            <div>
                <label class="block text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-2">Subject</label>
                <input type="text" name="subject" value="{{ old('subject') }}"
                       class="w-full border-0 border-b border-neutral-300 dark:border-neutral-700 bg-transparent focus:ring-0 focus:border-gold-500 px-0 py-2">
            </div>
            <div>
                <label class="block text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-2">Message</label>
                <textarea name="message" rows="4" required
                          class="w-full border-0 border-b border-neutral-300 dark:border-neutral-700 bg-transparent focus:ring-0 focus:border-gold-500 px-0 py-2">{{ old('message') }}</textarea>
            </div>
            <button type="submit" class="bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 px-8 py-3 text-xs tracking-widest uppercase hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors">
                Send Message
            </button>
        </form>
    </div>
@endsection
