@extends('layouts.app')

@section('title', 'Создать новость')

@section('content')
    <section class="hero">
        <div class="eyebrow">CRUD</div>
        <h1>Создать новость</h1>
    </section>

    <form class="form panel" method="post" action="{{ route('articles.store') }}">
        @include('articles._form', ['button' => 'Создать'])
    </form>
@endsection
