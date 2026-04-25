@extends('layouts.app')

@section('title', 'О нас')

@section('content')
    <section class="hero">
        <div class="eyebrow">О нас</div>
        <h1>Редакция учебного новостного сайта</h1>
    </section>

    <div class="panel">
        <p>Laravel News — учебный проект по дисциплине «Серверная веб-разработка».</p>
        <p>Сайт демонстрирует маршрутизацию, Blade-шаблоны, контроллеры, валидацию, CRUD, авторизацию, роли, политики, комментарии, почтовые уведомления и очереди задач.</p>
    </div>
@endsection
