<?php $__env->startSection('title', 'Создать новость'); ?>

<?php $__env->startSection('content'); ?>
    <section class="hero">
        <div class="eyebrow">CRUD</div>
        <h1>Создать новость</h1>
    </section>

    <form class="form panel" method="post" action="<?php echo e(route('articles.store')); ?>">
        <?php echo $__env->make('articles._form', ['button' => 'Создать'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\d6665\Desktop\Универ1\2 курс 2 семестр\Серверная\Laravelnews\resources\views/articles/create.blade.php ENDPATH**/ ?>