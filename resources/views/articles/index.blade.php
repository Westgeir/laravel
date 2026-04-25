@extends('layouts.app')

@section('title', 'Статьи')

@section('content')
    <section class="hero hero-row">
        <div>
            <div class="eyebrow">Новости из базы данных</div>
            <h1>Статьи</h1>
            <p>Список новостей с пагинацией и CRUD-управлением.</p>
        </div>
        <a class="button primary" href="{{ route('articles.create') }}">Создать новость</a>
    </section>

    <div class="article-list">
        @forelse ($articles as $article)
            <article class="card article-row">
                <div class="meta">{{ $article->category }} · {{ $article->published_at->format('d.m.Y') }}</div>
                <h2><a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a></h2>
                <p>{{ $article->preview }}</p>
                <div class="actions">
                    <a class="button" href="{{ route('articles.show', $article) }}">Читать</a>
                    <a class="button" href="{{ route('articles.edit', $article) }}">Редактировать</a>
                    <form method="post" action="{{ route('articles.destroy', $article) }}">
                        @csrf
                        @method('delete')
                        <button class="danger" type="submit">Удалить</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="panel">Новостей пока нет.</div>
        @endforelse
    </div>

    {{ $articles->links('vendor.pagination.news') }}
@endsection
