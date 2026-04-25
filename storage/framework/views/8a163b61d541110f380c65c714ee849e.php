<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'Laravel News'); ?></title>
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body>
    <header class="site-header">
        <div class="container nav">
            <a class="brand" href="<?php echo e(route('home')); ?>">Laravel News</a>
            <nav class="menu">
                <a href="<?php echo e(route('home')); ?>">Главная</a>
                <a href="<?php echo e(route('articles.index')); ?>">Статьи</a>
                <a href="<?php echo e(route('about')); ?>">О нас</a>
                <a href="<?php echo e(route('contacts')); ?>">Контакты</a>
                <a href="<?php echo e(route('signin.create')); ?>">Signin</a>
            </nav>
        </div>
    </header>

    <main class="main">
        <div class="container">
            <?php if(session('status')): ?>
                <div class="notice"><?php echo e(session('status')); ?></div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="errors">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div><?php echo e($error); ?></div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>

    <footer class="site-footer">
        <div class="container">Бурчанинова Д. А. 243-321</div>
    </footer>
</body>
</html>
<?php /**PATH C:\Users\d6665\Desktop\Универ1\2 курс 2 семестр\Серверная\Laravelnews\resources\views/layouts/app.blade.php ENDPATH**/ ?>