@extends('layouts.app')

@section('title', 'Контакты')

@section('content')
    <section class="hero">
        <div class="eyebrow">Контакты</div>
        <h1>Связь с редакцией</h1>
    </section>

    <div class="grid">
        @foreach ($contacts as $contact)
            <div class="card">
                <div class="meta">{{ $contact['label'] }}</div>
                <h2>{{ $contact['value'] }}</h2>
            </div>
        @endforeach
    </div>
@endsection
