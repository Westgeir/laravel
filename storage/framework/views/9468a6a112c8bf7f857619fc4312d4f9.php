<?php $__env->startSection('title', 'Статьи'); ?>

<?php $__env->startSection('content'); ?>
    <section class="hero hero-row">
        <div>
            <div class="eyebrow">Новости из базы данных</div>
            <h1>Статьи</h1>
            <p>Список новостей с пагинацией и CRUD-управлением.</p>
        </div>
        <a class="button primary" href="<?php echo e(route('articles.create')); ?>">Создать новость</a>
    </section>

    <div class="article-list">
        <?php $__empty_1 = true; $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="card article-row">
                <div class="meta"><?php echo e($article->category); ?> · <?php echo e($article->published_at->format('d.m.Y')); ?></div>
                <h2><a href="<?php echo e(route('articles.show', $article)); ?>"><?php echo e($article->title); ?></a></h2>
                <p><?php echo e($article->preview); ?></p>
                <div class="actions">
                    <a class="button" href="<?php echo e(route('articles.show', $article)); ?>">Читать</a>
                    <a class="button" href="<?php echo e(route('articles.edit', $article)); ?>">Редактировать</a>
                    <form method="post" action="<?php echo e(route('articles.destroy', $article)); ?>">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('delete'); ?>
                        <button class="danger" type="submit">Удалить</button>
                    </form>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="panel">Новостей пока нет.</div>
        <?php endif; ?>
    </div>

    <?php echo e($articles->links('vendor.pagination.news')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\d6665\Desktop\Универ1\2 курс 2 семестр\Серверная\Laravelnews\resources\views/articles/index.blade.php ENDPATH**/ ?>