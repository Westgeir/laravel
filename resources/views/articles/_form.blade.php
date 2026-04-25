@csrf
<label>
    Заголовок
    <input name="title" value="{{ old('title', $article->title ?? '') }}" required>
</label>
<label>
    Категория
    <input name="category" value="{{ old('category', $article->category ?? '') }}" required>
</label>
<label>
    Краткое описание
    <input name="preview" value="{{ old('preview', $article->preview ?? '') }}" required>
</label>
<label>
    Дата публикации
    <input type="date" name="published_at" value="{{ old('published_at', isset($article) ? $article->published_at->format('Y-m-d') : now()->format('Y-m-d')) }}" required>
</label>
<label>
    Текст новости
    <textarea name="body" required>{{ old('body', $article->body ?? '') }}</textarea>
</label>
<button class="primary" type="submit">{{ $button }}</button>
