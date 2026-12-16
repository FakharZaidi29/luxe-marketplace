<div class="group">
    <a href="<?php echo e(route('product.show', $product->slug)); ?>">
        <div class="aspect-[4/5] bg-neutral-100 dark:bg-neutral-900 overflow-hidden relative">
            <?php if($product->image): ?>
                <img src="<?php echo e(asset($product->image)); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
            <?php else: ?>
                <div class="w-full h-full flex items-center justify-center text-neutral-300 dark:text-neutral-700 font-serif text-sm">No Image</div>
            <?php endif; ?>
        </div>
        <div class="pt-4">
            <div class="text-[11px] tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-1">
                <?php echo e($product->category->name ?? $product->seller->shop_name ?? ''); ?>

            </div>
            <div class="font-serif text-lg text-neutral-900 dark:text-white leading-snug"><?php echo e($product->name); ?></div>
            <div class="text-sm text-neutral-600 dark:text-neutral-400 mt-1">$<?php echo e(number_format($product->price, 2)); ?></div>
        </div>
    </a>
    <form action="<?php echo e(route('cart.add')); ?>" method="POST" class="mt-3 add-to-cart-form">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
        <button type="submit" class="w-full border border-neutral-900 dark:border-neutral-200 text-neutral-900 dark:text-neutral-100 text-xs tracking-widest uppercase py-2.5 hover:bg-neutral-900 hover:text-white dark:hover:bg-white dark:hover:text-neutral-900 transition-colors">
            Add to Bag
        </button>
    </form>
</div>
<?php /**PATH /Users/ahsanali/Desktop/luxe-marketplace/resources/views/shop/partials/product-card.blade.php ENDPATH**/ ?>