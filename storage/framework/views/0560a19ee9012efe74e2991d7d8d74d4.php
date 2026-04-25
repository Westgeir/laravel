<?php $__env->startSection('title', 'JSON-новости'); ?>

<?php $__env->startSection('content'); ?>
    <section class="hero">
        <div class="eyebrow">Главная</div>
        <h1>Новости</h1>
        <p>Данные загружаются из JSON-файла в папке public.</p>
    </section>

    <div class="grid">
        <?php $__currentLoopData = $news; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <article class="card news-card">
                <a href="<?php echo e(route('gallery', $item['slug'])); ?>">
                    <img src="<?php echo e(asset(ltrim($item['preview_image'], '/'))); ?>" alt="<?php echo e($item['title']); ?>">
                </a>
                <div class="meta"><?php echo e($item['category']); ?> · <?php echo e($item['date']); ?></div>
                <h2><?php echo e($item['title']); ?></h2>
                <p><?php echo e($item['summary']); ?></p>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\d6665\Desktop\Универ1\2 курс 2 семестр\Серверная\Laravelnews\resources\views/pages/home.blade.php ENDPATH**/ ?>