@extends('layouts.app')

@section('title', $article['Название'])

@section('content')
    <h1>{{ $article['Название'] }}</h1>
    <p><em>{{ $article['Дата'] }}</em></p>

    <img src="{{ asset($article['full_image']) }}" style="max-width:100%" alt="{{ $article['Название'] }}">

    <h3>{{ $article['Краткое описание'] }}</h3>
    <p>{{ $article['Описание'] }}</p>

    <p><a href="/">← Назад</a></p>
@endsection
