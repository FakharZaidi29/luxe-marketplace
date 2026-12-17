<footer class="border-t border-neutral-200 dark:border-neutral-800 mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-2 md:grid-cols-5 gap-8">
        <div class="col-span-2 md:col-span-1">
            <div class="font-serif text-2xl text-neutral-900 dark:text-white mb-3">LUXE</div>
            <p class="text-sm text-neutral-500 dark:text-neutral-400 leading-relaxed">
                A curated marketplace from independent sellers, presented with the care of a boutique.
            </p>
        </div>

        <div>
            <div class="text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-3">Shop</div>
            <ul class="space-y-2 text-sm text-neutral-600 dark:text-neutral-300">
                <li><a href="{{ route('home') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Home</a></li>
                <li><a href="{{ route('shop.index') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Shop</a></li>
                <li><a href="{{ route('cart.index') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Bag</a></li>
                @auth
                    <li><a href="{{ route('wishlist.index') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Wishlist</a></li>
                @endauth
            </ul>
        </div>

        <div>
            <div class="text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-3">Company</div>
            <ul class="space-y-2 text-sm text-neutral-600 dark:text-neutral-300">
                <li><a href="{{ route('about') }}" class="hover:text-gold-600 dark:hover:text-gold-400">About Us</a></li>
                <li><a href="{{ route('contact') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Contact Us</a></li>
                @auth
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="hover:text-gold-600 dark:hover:text-gold-400">Logout</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Login</a></li>
                @endauth
            </ul>
        </div>

        <div>
            <div class="text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-3">Legal</div>
            <ul class="space-y-2 text-sm text-neutral-600 dark:text-neutral-300">
                <li><a href="{{ route('terms') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Terms of Service</a></li>
                <li><a href="{{ route('privacy') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Privacy Policy</a></li>
                <li><a href="{{ route('returns') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Returns &amp; Refunds</a></li>
            </ul>
        </div>

        <div>
            <div class="text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-3">Get in Touch</div>
            <ul class="space-y-2 text-sm text-neutral-600 dark:text-neutral-300">
                <li>support@luxe.com</li>
                <li>Mon – Sat, 9am – 6pm</li>
            </ul>
        </div>
    </div>
    <div class="border-t border-neutral-200 dark:border-neutral-800 py-5 flex flex-col sm:flex-row items-center justify-center gap-2 text-center text-xs text-neutral-400 dark:text-neutral-500">
        <span>&copy; {{ date('Y') }} Luxe Marketplace. All rights reserved.</span>
    </div>
</footer>
