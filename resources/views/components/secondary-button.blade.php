<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-6 py-2.5 bg-transparent border border-neutral-900 dark:border-neutral-200 font-medium text-xs text-neutral-900 dark:text-neutral-100 uppercase tracking-widest hover:bg-neutral-900 hover:text-white dark:hover:bg-white dark:hover:text-neutral-900 focus:outline-none focus:ring-1 focus:ring-gold-500 focus:ring-offset-2 disabled:opacity-25 transition-colors ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
