<?php $__env->startSection('title', 'Signin JSON'); ?>

<?php $__env->startSection('content'); ?>
    <section class="hero">
        <div class="eyebrow">Лабораторная 3</div>
        <h1>Форма регистрации с JSON-ответом</h1>
    </section>

    <form class="form panel" method="post" action="<?php echo e(route('signin.registration')); ?>">
        <?php echo csrf_field(); ?>
        <label>
            Имя
            <input name="name" value="<?php echo e(old('name')); ?>" required>
        </label>
        <label>
            Email
            <input type="email" name="email" value="<?php echo e(old('email')); ?>" required>
        </label>
        <label>
            Пароль
            <input type="password" name="password" required>
        </label>
        <button class="primary" type="submit">Отправить</button>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\d6665\Desktop\Универ1\2 курс 2 семестр\Серверная\Laravelnews\resources\views/auth/signin.blade.php ENDPATH**/ ?>