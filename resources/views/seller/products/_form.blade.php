<div>
 <label class="block text-sm font-medium mb-1">Product Name</label>
 <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required class="w-full border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 rounded-sm focus:border-gold-500 focus:ring-gold-500">
</div>

<div>
 <label class="block text-sm font-medium mb-1">Category</label>
 <select name="category_id" class="w-full border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 rounded-sm focus:border-gold-500 focus:ring-gold-500">
 <option value="">-- None --</option>
 @foreach ($categories as $cat)
 <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id ?? null) == $cat->id)>{{ $cat->name }}</option>
 @endforeach
 </select>
</div>

<div>
 <label class="block text-sm font-medium mb-1">Description</label>
 <textarea name="description" rows="3" class="w-full border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 rounded-sm focus:border-gold-500 focus:ring-gold-500">{{ old('description', $product->description ?? '') }}</textarea>
</div>

<div class="grid grid-cols-2 gap-4">
 <div>
 <label class="block text-sm font-medium mb-1">Price ($)</label>
 <input type="number" step="0.01" name="price" value="{{ old('price', $product->price ?? '') }}" required class="w-full border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 rounded-sm focus:border-gold-500 focus:ring-gold-500">
 </div>
 <div>
 <label class="block text-sm font-medium mb-1">Stock</label>
 <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" required class="w-full border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 rounded-sm focus:border-gold-500 focus:ring-gold-500">
 </div>
</div>

<div>
 <label class="block text-sm font-medium mb-1">Main Product Image</label>
 <input type="file" name="image" accept="image/*" class="w-full">
 @if (!empty($product) && $product->image)
 <img src="{{ asset($product->image) }}" class="w-20 h-20 object-cover rounded mt-2">
 @endif
</div>

<div>
 <label class="block text-sm font-medium mb-1">Additional Images (up to 4, optional)</label>
 <input type="file" name="gallery_images[]" accept="image/*" multiple class="w-full">
 @if (!empty($product) && $product->images->count())
 <div class="flex flex-wrap gap-3 mt-3">
 @foreach ($product->images as $img)
 <div class="relative">
 <img src="{{ asset($img->path) }}" class="w-16 h-16 object-cover rounded border dark:border-neutral-700">
 <form action="{{ route('seller.products.images.destroy', $img) }}" method="POST" class="absolute -top-2 -right-2" onsubmit="return confirm('Remove this image?')">
 @csrf @method('DELETE')
 <button type="submit" class="bg-red-600 text-white rounded-full w-5 h-5 text-xs leading-none">&times;</button>
 </form>
 </div>
 @endforeach
 </div>
 @endif
</div>

<label class="flex items-center gap-2">
 <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))>
 <span class="text-sm">Active (visible in shop)</span>
</label>
