@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-xs tracking-widest uppercase text-neutral-500 dark:text-neutral-400 mb-1.5']) }}>
    {{ $value ?? $slot }}
</label>
