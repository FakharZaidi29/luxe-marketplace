<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-6 py-2.5 bg-neutral-900 dark:bg-white border border-transparent font-medium text-xs text-white dark:text-neutral-900 uppercase tracking-widest hover:bg-gold-700 dark:hover:bg-gold-300 focus:outline-none focus:ring-1 focus:ring-gold-500 focus:ring-offset-2 transition-colors ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
