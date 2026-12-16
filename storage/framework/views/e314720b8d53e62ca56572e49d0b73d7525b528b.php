<?php $__env->startSection('title', 'Your Bag'); ?>
<?php $__env->startSection('breadcrumbs'); ?>
    <a href="<?php echo e(route('home')); ?>" class="hover:text-gold-600 dark:hover:text-gold-400">Home</a> / Bag
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <h1 class="font-serif text-3xl font-semibold text-neutral-900 dark:text-white mb-10">Your Bag</h1>

    <?php if(count($items) === 0): ?>
        <p class="text-neutral-500 dark:text-neutral-400">Your bag is empty. <a href="<?php echo e(route('shop.index')); ?>" class="text-gold-600 dark:text-gold-400 border-b border-gold-500">Continue shopping</a>.</p>
    <?php else: ?>
        <div class="divide-y divide-neutral-200 dark:divide-neutral-800 border-t border-b border-neutral-200 dark:border-neutral-800">
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-center justify-between py-5">
                    <div class="flex items-center gap-5">
                        <div class="w-20 h-20 bg-neutral-100 dark:bg-neutral-900 overflow-hidden flex items-center justify-center">
                            <?php if($row['product']->image): ?>
                                <img src="<?php echo e(asset($row['product']->image)); ?>" class="w-full h-full object-cover">
                            <?php endif; ?>
                        </div>
                        <div>
                            <div class="font-serif text-base text-neutral-900 dark:text-white"><?php echo e($row['product']->name); ?></div>
                            <div class="text-sm text-neutral-400 dark:text-neutral-500">$<?php echo e(number_format($row['product']->price, 2)); ?></div>
                        </div>
                    </div>

                    <div class="flex items-center gap-6">
                        <form action="<?php echo e(route('cart.update')); ?>" method="POST" class="flex items-center gap-2">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="product_id" value="<?php echo e($row['product']->id); ?>">
                            <input type="number" name="qty" value="<?php echo e($row['qty']); ?>" min="0"
                                   class="w-16 border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100 text-sm">
                            <button class="text-[11px] tracking-widest uppercase text-gold-600 dark:text-gold-400">Update</button>
                        </form>

                        <div class="font-medium w-20 text-right text-neutral-900 dark:text-white">$<?php echo e(number_format($row['subtotal'], 2)); ?></div>

                        <form action="<?php echo e(route('cart.remove')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="product_id" value="<?php echo e($row['product']->id); ?>">
                            <button class="text-red-500 text-[11px] tracking-widest uppercase">Remove</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="flex justify-between items-center mt-8">
            <div class="font-serif text-2xl text-neutral-900 dark:text-white">Total: $<?php echo e(number_format($total, 2)); ?></div>

            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('checkout.index')); ?>" class="text-white px-8 py-3 bg-neutral-900 dark:bg-white dark:text-neutral-900 hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors text-xs tracking-widest uppercase">
                    Proceed to Checkout
                </a>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="text-white px-8 py-3 bg-neutral-900 dark:bg-white dark:text-neutral-900 hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors text-xs tracking-widest uppercase">
                    Login to Checkout
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.shop', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/ahsanali/Desktop/luxe-marketplace/resources/views/cart/index.blade.php ENDPATH**/ ?>