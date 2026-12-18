@php
    $user = auth()->user();
    $links = [
        ['route' => 'admin.dashboard', 'label' => 'Dashboard'],
        ['route' => 'admin.analytics', 'label' => 'Analytics'],
        ['route' => 'admin.categories.index', 'label' => 'Categories', 'permission' => 'manage_categories'],
        ['route' => 'admin.products.index', 'label' => 'Products', 'permission' => 'manage_products'],
        ['route' => 'admin.orders.index', 'label' => 'Orders', 'permission' => 'manage_orders'],
        ['route' => 'admin.coupons.index', 'label' => 'Coupons', 'permission' => 'manage_coupons'],
        ['route' => 'admin.reviews.index', 'label' => 'Reviews', 'permission' => 'manage_reviews'],
        ['route' => 'admin.messages.index', 'label' => 'Messages', 'permission' => 'manage_messages'],
        ['route' => 'admin.users.index', 'label' => 'Users'],
    ];

    if ($user->isSuperAdmin()) {
        $links[] = ['route' => 'admin.staff.index', 'label' => 'Staff'];
    }

    $links = array_filter($links, fn ($link) => !isset($link['permission']) || $user->hasPermission($link['permission']));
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
