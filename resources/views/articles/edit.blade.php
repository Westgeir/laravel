@extends('layouts.app')

@section('title', 'Редактировать новость')

@section('content')
    <section class="hero">
        <div class="eyebrow">CRUD</div>
        <h1>Редактировать новость</h1>
    </section>

    <form class="form panel" method="post" action="{{ route('articles.update', $article) }}">
        @method('put')
        @include('articles._form', ['button' => 'Сохранить'])
    </form>
@endsection
