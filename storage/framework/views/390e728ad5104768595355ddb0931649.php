<?php $__env->startSection('title', 'Контакты'); ?>

<?php $__env->startSection('content'); ?>
    <section class="hero">
        <div class="eyebrow">Контакты</div>
        <h1>Связь с редакцией</h1>
    </section>

    <div class="grid">
        <?php $__currentLoopData = $contacts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contact): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card">
                <div class="meta"><?php echo e($contact['label']); ?></div>
                <h2><?php echo e($contact['value']); ?></h2>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\d6665\Desktop\Универ1\2 курс 2 семестр\Серверная\Laravelnews\resources\views/pages/contacts.blade.php ENDPATH**/ ?>