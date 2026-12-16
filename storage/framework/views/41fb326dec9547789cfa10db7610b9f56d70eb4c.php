<?php $__env->startSection('title', 'Home'); ?>

<?php $__env->startSection('content'); ?>
    <div class="relative overflow-hidden bg-neutral-900 dark:bg-black text-white -mt-8 mb-16">
        <div class="max-w-7xl mx-auto px-6 py-24 text-center">
            <p class="text-gold-400 text-xs tracking-[0.3em] uppercase mb-5">The New Collection</p>
            <h1 class="font-serif text-5xl md:text-6xl font-semibold mb-5 leading-tight">Luxe Marketplace</h1>
            <p class="text-neutral-300 text-base max-w-xl mx-auto mb-9">
                Curated goods from independent sellers, presented with the care of a boutique.
            </p>
            <a href="<?php echo e(route('shop.index')); ?>"
               class="inline-block border border-gold-400 text-gold-300 hover:bg-gold-400 hover:text-neutral-900 text-xs tracking-widest uppercase px-9 py-3 transition-colors">
                Discover the Collection
            </a>
        </div>
        <div class="absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-transparent via-gold-500/60 to-transparent"></div>
    </div>

    <div class="flex items-center justify-between mb-8">
        <h2 class="font-serif text-2xl font-semibold text-neutral-900 dark:text-white">Shop by Category</h2>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-px bg-neutral-200 dark:bg-neutral-800 mb-20">
        <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <a href="<?php echo e(route('shop.index', ['category' => $cat->slug])); ?>"
               class="group bg-[#faf8f5] dark:bg-neutral-950 p-6 text-center hover:bg-neutral-900 dark:hover:bg-black transition-colors">
                <div class="font-serif text-base text-neutral-900 dark:text-white group-hover:text-gold-300"><?php echo e($cat->name); ?></div>
                <div class="text-[11px] tracking-wide text-neutral-400 dark:text-neutral-500 group-hover:text-neutral-400 mt-1"><?php echo e($cat->products_count); ?> ITEMS</div>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-neutral-400 col-span-full p-6">No categories yet.</p>
        <?php endif; ?>
    </div>

    <div class="flex items-center justify-between mb-8">
        <h2 class="font-serif text-2xl font-semibold text-neutral-900 dark:text-white">Featured Pieces</h2>
        <a href="<?php echo e(route('shop.index')); ?>" class="text-xs tracking-widest uppercase text-neutral-500 dark:text-neutral-400 hover:text-gold-600 dark:hover:text-gold-400 border-b border-transparent hover:border-gold-500 pb-0.5">View All</a>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-8">
        <?php $__empty_1 = true; $__currentLoopData = $featured; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php echo $__env->make('shop.partials.product-card', ['product' => $product], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-neutral-400 col-span-full">No products yet — check back soon!</p>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.shop', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/ahsanali/Desktop/luxe-marketplace/resources/views/shop/home.blade.php ENDPATH**/ ?>