<nav x-data="{ open: false }" class="bg-[#faf8f5] dark:bg-neutral-950 border-b border-neutral-200 dark:border-neutral-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="font-serif text-3xl tracking-wide font-semibold text-neutral-900 dark:text-white">
                        LUXE
                    </a>
                </div>

                <div class="hidden space-x-8 sm:ml-12 sm:flex items-center text-sm tracking-wide uppercase">
                    <a href="{{ route('home') }}" class="text-neutral-600 dark:text-neutral-300 hover:text-gold-600 dark:hover:text-gold-400 transition-colors">Home</a>
                    <a href="{{ route('shop.index') }}" class="text-neutral-600 dark:text-neutral-300 hover:text-gold-600 dark:hover:text-gold-400 transition-colors">Shop</a>
                    <a href="{{ route('about') }}" class="text-neutral-600 dark:text-neutral-300 hover:text-gold-600 dark:hover:text-gold-400 transition-colors">About</a>
                    <a href="{{ route('contact') }}" class="text-neutral-600 dark:text-neutral-300 hover:text-gold-600 dark:hover:text-gold-400 transition-colors">Contact</a>

                    @auth
                        @if(auth()->user()->isBuyer())
                            <a href="{{ route('orders.history') }}" class="text-neutral-600 dark:text-neutral-300 hover:text-gold-600 dark:hover:text-gold-400 transition-colors">My Orders</a>
                        @endif
                        @if(auth()->user()->isSeller())
                            <a href="{{ route('seller.products.index') }}" class="text-neutral-600 dark:text-neutral-300 hover:text-gold-600 dark:hover:text-gold-400 transition-colors">My Products</a>
                        @endif
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-neutral-600 dark:text-neutral-300 hover:text-gold-600 dark:hover:text-gold-400 transition-colors">Admin Panel</a>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ml-6 space-x-5">
                <button
                    type="button"
                    onclick="window.toggleTheme()"
                    class="p-2 text-neutral-500 dark:text-neutral-300 hover:text-gold-600 dark:hover:text-gold-400 focus:outline-none"
                    title="Toggle dark mode"
                >
                    <svg class="h-5 w-5 hidden dark:inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <svg class="h-5 w-5 inline dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 1020.354 15.354z" />
                    </svg>
                </button>

                @auth
                    <a href="{{ route('wishlist.index') }}" class="text-sm tracking-wide uppercase text-neutral-700 dark:text-neutral-200 hover:text-gold-600 dark:hover:text-gold-400 transition-colors border-b border-transparent hover:border-gold-500 pb-0.5">
                        Wishlist
                    </a>
                @endauth

                <a href="{{ route('cart.index') }}" class="text-sm tracking-wide uppercase text-neutral-700 dark:text-neutral-200 hover:text-gold-600 dark:hover:text-gold-400 transition-colors border-b border-transparent hover:border-gold-500 pb-0.5">
                    Bag
                </a>

                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center text-sm tracking-wide uppercase text-neutral-700 dark:text-neutral-200 hover:text-gold-600 dark:hover:text-gold-400 focus:outline-none transition-colors">
                                {{ Str::limit(Auth::user()->name, 14) }}
                                <svg class="ml-1.5 h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">{{ __('Settings') }}</x-dropdown-link>

                            @if(auth()->user()->isBuyer())
                                <x-dropdown-link :href="route('orders.history')">{{ __('My Orders') }}</x-dropdown-link>
                            @endif

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <x-dropdown align="right" width="56">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-5 py-2 text-xs tracking-widest uppercase font-medium text-white dark:text-neutral-900 bg-neutral-900 dark:bg-white hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors focus:outline-none">
                                Account
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="px-4 py-1 text-xs text-neutral-400 uppercase">Buyer</div>
                            <x-dropdown-link :href="route('login')">Buyer Login</x-dropdown-link>
                            <x-dropdown-link :href="route('register')">Register (Buyer/Seller)</x-dropdown-link>

                            <div class="border-t mt-1 pt-1 px-4 py-1 text-xs text-neutral-400 uppercase">Seller</div>
                            <x-dropdown-link :href="route('login')">Seller Login</x-dropdown-link>

                            <div class="border-t mt-1 pt-1 px-4 py-1 text-xs text-neutral-400 uppercase">Admin</div>
                            <x-dropdown-link :href="route('login')">Admin Login</x-dropdown-link>
                        </x-slot>
                    </x-dropdown>
                @endauth
            </div>

            <div class="-mr-2 flex items-center sm:hidden space-x-2">
                <button
                    type="button"
                    onclick="window.toggleTheme()"
                    class="p-2 text-neutral-500 dark:text-neutral-300"
                    title="Toggle dark mode"
                >
                    <svg class="h-5 w-5 hidden dark:inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <svg class="h-5 w-5 inline dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 1020.354 15.354z" />
                    </svg>
                </button>
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 text-neutral-500 dark:text-neutral-300 focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-neutral-200 dark:border-neutral-800">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('home')">Home</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('shop.index')">Shop</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('cart.index')">Bag</x-responsive-nav-link>
            @auth
                <x-responsive-nav-link :href="route('wishlist.index')">Wishlist</x-responsive-nav-link>
            @endauth
            <x-responsive-nav-link :href="route('about')">About</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('contact')">Contact</x-responsive-nav-link>
        </div>

        <div class="pt-4 pb-1 border-t border-neutral-200 dark:border-neutral-800">
            @auth
                <div class="px-4"><div class="font-medium text-base text-neutral-800 dark:text-neutral-100">{{ Auth::user()->name }}</div></div>
                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">Settings</x-responsive-nav-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                            Log Out
                        </x-responsive-nav-link>
                    </form>
                </div>
            @else
                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('login')">Login</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('register')">Register</x-responsive-nav-link>
                </div>
            @endauth
        </div>
    </div>
</nav>

<script>
    window.toggleTheme = function () {
        const isDark = document.documentElement.classList.toggle('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
    };
</script>
