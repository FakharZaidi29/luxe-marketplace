@php $coupon = $coupon ?? null; @endphp

<div>
    <label class="block text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-2">Code</label>
    <input type="text" name="code" value="{{ old('code', $coupon->code ?? '') }}" required
           class="w-full uppercase border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100 text-sm">
    @error('code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-2">Discount Type</label>
        <select name="type" class="w-full border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 text-sm">
            <option value="percent" {{ old('type', $coupon->type ?? '') === 'percent' ? 'selected' : '' }}>Percentage (%)</option>
            <option value="fixed" {{ old('type', $coupon->type ?? '') === 'fixed' ? 'selected' : '' }}>Fixed Amount ($)</option>
        </select>
    </div>
    <div>
        <label class="block text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-2">Value</label>
        <input type="number" step="0.01" name="value" value="{{ old('value', $coupon->value ?? '') }}" required
               class="w-full border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100 text-sm">
    </div>
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-2">Minimum Order ($)</label>
        <input type="number" step="0.01" name="min_order_total" value="{{ old('min_order_total', $coupon->min_order_total ?? 0) }}"
               class="w-full border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100 text-sm">
    </div>
    <div>
        <label class="block text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-2">Max Uses (optional)</label>
        <input type="number" name="max_uses" value="{{ old('max_uses', $coupon->max_uses ?? '') }}"
               class="w-full border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100 text-sm">
    </div>
</div>

<div>
    <label class="block text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-2">Expires On (optional)</label>
    <input type="date" name="expires_at" value="{{ old('expires_at', optional($coupon->expires_at ?? null)->format('Y-m-d')) }}"
           class="w-full border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100 text-sm">
</div>
