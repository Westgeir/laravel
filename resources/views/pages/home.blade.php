@extends('layouts.app')

@section('title', 'JSON-новости')

@section('content')
    <section class="hero">
        <div class="eyebrow">Главная</div>
        <h1>Новости</h1>
        <p>Данные загружаются из JSON-файла в папке public.</p>
    </section>

    <div class="grid">
        @foreach ($news as $item)
            <article class="card news-card">
                <a href="{{ route('gallery', $item['slug']) }}">
                    <img src="{{ asset(ltrim($item['preview_image'], '/')) }}" alt="{{ $item['title'] }}">
                </a>
                <div class="meta">{{ $item['category'] }} · {{ $item['date'] }}</div>
                <h2>{{ $item['title'] }}</h2>
                <p>{{ $item['summary'] }}</p>
            </article>
        @endforeach
    </div>
@endsection
