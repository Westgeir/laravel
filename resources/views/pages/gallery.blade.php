@extends('layouts.app')

@section('title', $item['title'])

@section('content')
    <section class="hero">
        <div class="eyebrow">{{ $item['category'] }} · {{ $item['date'] }}</div>
        <h1>{{ $item['title'] }}</h1>
        <p>{{ $item['summary'] }}</p>
    </section>

    <img class="gallery-image" src="{{ asset(ltrim($item['full_image'], '/')) }}" alt="{{ $item['title'] }}">
@endsection
