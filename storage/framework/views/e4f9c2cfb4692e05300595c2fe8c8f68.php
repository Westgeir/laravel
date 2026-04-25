<?php $__env->startSection('title', 'Редактировать новость'); ?>

<?php $__env->startSection('content'); ?>
    <section class="hero">
        <div class="eyebrow">CRUD</div>
        <h1>Редактировать новость</h1>
    </section>

    <form class="form panel" method="post" action="<?php echo e(route('articles.update', $article)); ?>">
        <?php echo method_field('put'); ?>
        <?php echo $__env->make('articles._form', ['button' => 'Сохранить'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\d6665\Desktop\Универ1\2 курс 2 семестр\Серверная\Laravelnews\resources\views/articles/edit.blade.php ENDPATH**/ ?>