@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'w-full border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100 focus:border-gold-500 focus:ring-gold-500 rounded-sm']) !!}>
