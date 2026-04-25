@extends('layouts.app')

@section('title', $article->title)

@section('content')
    <article class="panel">
        <div class="meta">{{ $article->category }} · {{ $article->published_at->format('d.m.Y') }}</div>
        <h1>{{ $article->title }}</h1>
        <p>{{ $article->preview }}</p>
        <div>{!! nl2br(e($article->body)) !!}</div>
    </article>

    <div class="actions" style="margin-top: 18px;">
        <a class="button" href="{{ route('articles.index') }}">К списку</a>
        <a class="button" href="{{ route('articles.edit', $article) }}">Редактировать</a>
        <form method="post" action="{{ route('articles.destroy', $article) }}">
            @csrf
            @method('delete')
            <button class="danger" type="submit">Удалить</button>
        </form>
    </div>
@endsection
