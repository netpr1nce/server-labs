@extends('layouts.app')

@section('title', $article['Название'])

@section('content')
    <h1>{{ $article['Название'] }}</h1>
    <p>{{ $article['Дата'] }}</p>
    <img src="{{ asset($article['full_image']) }}" style="max-width:100%" alt="{{ $article['Название'] }}">
    <p><a href="/">← Назад</a></p>
@endsection