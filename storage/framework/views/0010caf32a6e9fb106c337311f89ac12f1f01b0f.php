<?php $__env->startSection('title', 'Shop'); ?>
<?php $__env->startSection('breadcrumbs'); ?>
    <a href="<?php echo e(route('home')); ?>" class="hover:text-gold-600 dark:hover:text-gold-400">Home</a> / Shop
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <h1 class="font-serif text-3xl font-semibold text-neutral-900 dark:text-white mb-10">The Collection</h1>

    <div class="flex flex-col md:flex-row gap-12">
        <aside class="w-full md:w-56 shrink-0">
            <h3 class="text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-4">Categories</h3>
            <ul class="space-y-2.5 text-sm">
                <li>
                    <a href="<?php echo e(route('shop.index')); ?>"
                       class="<?php echo e(request('category') ? 'text-neutral-500 dark:text-neutral-400' : 'text-gold-600 dark:text-gold-400 font-medium'); ?> hover:text-gold-600 dark:hover:text-gold-400">
                        All
                    </a>
                </li>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li>
                        <a href="<?php echo e(route('shop.index', ['category' => $cat->slug])); ?>"
                           class="<?php echo e(request('category') === $cat->slug ? 'text-gold-600 dark:text-gold-400 font-medium' : 'text-neutral-500 dark:text-neutral-400'); ?> hover:text-gold-600 dark:hover:text-gold-400">
                            <?php echo e($cat->name); ?> <span class="text-neutral-300 dark:text-neutral-600">(<?php echo e($cat->products_count); ?>)</span>
                        </a>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>

            <form action="<?php echo e(route('shop.index')); ?>" method="GET" class="mt-10">
                <?php if(request('category')): ?>
                    <input type="hidden" name="category" value="<?php echo e(request('category')); ?>">
                <?php endif; ?>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search..."
                       class="w-full border-0 border-b border-neutral-300 dark:border-neutral-700 bg-transparent focus:ring-0 focus:border-gold-500 text-sm px-0 py-2">
                <button class="mt-4 w-full bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 text-xs tracking-widest uppercase py-2.5 hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors">Search</button>
            </form>
        </aside>

        <div class="flex-1">
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-x-8 gap-y-12">
                <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php echo $__env->make('shop.partials.product-card', ['product' => $product], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-neutral-400 col-span-full">No products found.</p>
                <?php endif; ?>
            </div>

            <div class="mt-12">
                <?php echo e($products->links()); ?>

            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.shop', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/ahsanali/Desktop/luxe-marketplace/resources/views/shop/index.blade.php ENDPATH**/ ?>