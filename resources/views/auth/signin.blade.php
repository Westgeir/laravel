@extends('layouts.app')

@section('title', 'Signin JSON')

@section('content')
    <section class="hero">
        <div class="eyebrow">Лабораторная 3</div>
        <h1>Форма регистрации с JSON-ответом</h1>
    </section>

    <form class="form panel" method="post" action="{{ route('signin.registration') }}">
        @csrf
        <label>
            Имя
            <input name="name" value="{{ old('name') }}" required>
        </label>
        <label>
            Email
            <input type="email" name="email" value="{{ old('email') }}" required>
        </label>
        <label>
            Пароль
            <input type="password" name="password" required>
        </label>
        <button class="primary" type="submit">Отправить</button>
    </form>
@endsection
