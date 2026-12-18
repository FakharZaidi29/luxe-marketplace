@props(['active'])

@php
$classes = ($active ?? false)
 ? 'inline-flex items-center px-1 pt-1 border-b-2 border-gold-500 text-sm font-medium leading-5 text-neutral-900 dark:text-white focus:outline-none focus:border-gold-600 transition duration-150 ease-in-out'
 : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-neutral-500 dark:text-neutral-400 hover:text-neutral-700 dark:hover:text-gray-200 hover:border-neutral-300 dark:hover:border-gray-600 focus:outline-none focus:text-neutral-700 focus:border-neutral-300 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
 {{ $slot }}
</a>
