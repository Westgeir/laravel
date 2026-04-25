<?php $__env->startSection('title', $item['title']); ?>

<?php $__env->startSection('content'); ?>
    <section class="hero">
        <div class="eyebrow"><?php echo e($item['category']); ?> · <?php echo e($item['date']); ?></div>
        <h1><?php echo e($item['title']); ?></h1>
        <p><?php echo e($item['summary']); ?></p>
    </section>

    <img class="gallery-image" src="<?php echo e(asset(ltrim($item['full_image'], '/'))); ?>" alt="<?php echo e($item['title']); ?>">
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\d6665\Desktop\Универ1\2 курс 2 семестр\Серверная\Laravelnews\resources\views/pages/gallery.blade.php ENDPATH**/ ?>