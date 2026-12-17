@php
    $links = [
        ['route' => 'admin.dashboard', 'label' => 'Dashboard'],
        ['route' => 'admin.categories.index', 'label' => 'Categories'],
        ['route' => 'admin.products.index', 'label' => 'Products'],
        ['route' => 'admin.orders.index', 'label' => 'Orders'],
        ['route' => 'admin.coupons.index', 'label' => 'Coupons'],
        ['route' => 'admin.reviews.index', 'label' => 'Reviews'],
        ['route' => 'admin.messages.index', 'label' => 'Messages'],
        ['route' => 'admin.users.index', 'label' => 'Users'],
    ];
@endphp

<div class="flex flex-wrap gap-1 border-b border-neutral-200 dark:border-neutral-800 mb-8 -mt-2">
    @foreach ($links as $link)
        <a href="{{ route($link['route']) }}"
           class="px-4 py-2.5 text-xs tracking-widest uppercase border-b-2 transition-colors
           {{ request()->routeIs(explode('.', $link['route'])[0].'.'.explode('.', $link['route'])[1].'*')
                ? 'border-gold-500 text-neutral-900 dark:text-white'
                : 'border-transparent text-neutral-400 dark:text-neutral-500 hover:text-neutral-700 dark:hover:text-neutral-200' }}">
            {{ $link['label'] }}
        </a>
    @endforeach
</div>
