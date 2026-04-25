<?php echo csrf_field(); ?>
<label>
    Заголовок
    <input name="title" value="<?php echo e(old('title', $article->title ?? '')); ?>" required>
</label>
<label>
    Категория
    <input name="category" value="<?php echo e(old('category', $article->category ?? '')); ?>" required>
</label>
<label>
    Краткое описание
    <input name="preview" value="<?php echo e(old('preview', $article->preview ?? '')); ?>" required>
</label>
<label>
    Дата публикации
    <input type="date" name="published_at" value="<?php echo e(old('published_at', isset($article) ? $article->published_at->format('Y-m-d') : now()->format('Y-m-d'))); ?>" required>
</label>
<label>
    Текст новости
    <textarea name="body" required><?php echo e(old('body', $article->body ?? '')); ?></textarea>
</label>
<button class="primary" type="submit"><?php echo e($button); ?></button>
<?php /**PATH C:\Users\d6665\Desktop\Универ1\2 курс 2 семестр\Серверная\Laravelnews\resources\views/articles/_form.blade.php ENDPATH**/ ?>