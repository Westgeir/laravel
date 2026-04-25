<?php $__env->startSection('title', $article->title); ?>

<?php $__env->startSection('content'); ?>
    <article class="panel">
        <div class="meta"><?php echo e($article->category); ?> · <?php echo e($article->published_at->format('d.m.Y')); ?></div>
        <h1><?php echo e($article->title); ?></h1>
        <p><?php echo e($article->preview); ?></p>
        <div><?php echo nl2br(e($article->body)); ?></div>
    </article>

    <div class="actions" style="margin-top: 18px;">
        <a class="button" href="<?php echo e(route('articles.index')); ?>">К списку</a>
        <a class="button" href="<?php echo e(route('articles.edit', $article)); ?>">Редактировать</a>
        <form method="post" action="<?php echo e(route('articles.destroy', $article)); ?>">
            <?php echo csrf_field(); ?>
            <?php echo method_field('delete'); ?>
            <button class="danger" type="submit">Удалить</button>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\d6665\Desktop\Универ1\2 курс 2 семестр\Серверная\Laravelnews\resources\views/articles/show.blade.php ENDPATH**/ ?>