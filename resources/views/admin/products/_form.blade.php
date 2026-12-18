@php $p = $product ?? null; @endphp

<div>
    <label class="block text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-2">Product Name</label>
    <input type="text" name="name" value="{{ old('name', $p->name ?? '') }}" required
           class="w-full border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 rounded-sm focus:border-gold-500 focus:ring-gold-500">
</div>

<div>
    <label class="block text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-2">Category</label>
    <select name="category_id" class="w-full border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 rounded-sm focus:border-gold-500 focus:ring-gold-500">
        <option value="">— None —</option>
        @foreach ($categories as $cat)
            <option value="{{ $cat->id }}" @selected(old('category_id', $p->category_id ?? null) == $cat->id)>{{ $cat->name }}</option>
        @endforeach
    </select>
</div>

<div>
    <label class="block text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-2">Description</label>
    <textarea name="description" rows="4"
              class="w-full border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 rounded-sm focus:border-gold-500 focus:ring-gold-500">{{ old('description', $p->description ?? '') }}</textarea>
</div>

<div class="grid grid-cols-2 gap-6">
    <div>
        <label class="block text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-2">Price ($)</label>
        <input type="number" step="0.01" name="price" value="{{ old('price', $p->price ?? '') }}" required
               class="w-full border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 rounded-sm focus:border-gold-500 focus:ring-gold-500">
    </div>
    <div>
        <label class="block text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-2">Stock</label>
        <input type="number" name="stock" value="{{ old('stock', $p->stock ?? 0) }}" required
               class="w-full border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 rounded-sm focus:border-gold-500 focus:ring-gold-500">
    </div>
</div>

<div>
    <label class="block text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-2">Main Product Image</label>
    <input type="file" name="image" accept="image/*" class="w-full text-sm text-neutral-500 dark:text-neutral-400">
    @if ($p && $p->image)
        <img src="{{ asset($p->image) }}" class="w-20 h-20 object-cover mt-3 border border-neutral-200 dark:border-neutral-800">
    @endif
</div>

<div>
    <label class="block text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-2">Additional Images (up to 4, optional)</label>
    <input type="file" name="gallery_images[]" accept="image/*" multiple class="w-full text-sm text-neutral-500 dark:text-neutral-400">
    @if ($p && $p->images->count())
        <div class="flex flex-wrap gap-3 mt-3">
            @foreach ($p->images as $img)
                <div class="relative">
                    <img src="{{ asset($img->path) }}" class="w-16 h-16 object-cover border border-neutral-200 dark:border-neutral-800">
                    <form action="{{ route('admin.products.images.destroy', $img) }}" method="POST" class="absolute -top-2 -right-2" onsubmit="return confirm('Remove this image?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="bg-red-600 text-white rounded-full w-5 h-5 text-xs leading-none">&times;</button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</div>

<label class="flex items-center gap-2 text-sm text-neutral-600 dark:text-neutral-300">
    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $p->is_active ?? true))>
    Active (visible in shop)
</label>
