@props(['active'])

@php
$classes = ($active ?? false)
 ? 'block w-full pl-3 pr-4 py-2 border-l-4 border-gold-500 text-left text-base font-medium text-gold-700 dark:text-gold-400 dark:text-indigo-300 bg-gold-50 dark:bg-gold-900/20 dark:bg-indigo-900/30 focus:outline-none focus:text-gold-800 dark:text-gold-300 focus:bg-indigo-100 focus:border-gold-600 transition duration-150 ease-in-out'
 : 'block w-full pl-3 pr-4 py-2 border-l-4 border-transparent text-left text-base font-medium text-neutral-600 dark:text-neutral-300 hover:text-neutral-800 dark:hover:text-gray-100 hover:bg-neutral-50 dark:hover:bg-neutral-800 hover:border-neutral-300 dark:hover:border-gray-600 focus:outline-none focus:text-neutral-800 focus:bg-neutral-50 focus:border-neutral-300 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
 {{ $slot }}
</a>
