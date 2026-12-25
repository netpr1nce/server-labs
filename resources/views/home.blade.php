@extends('layouts.app')

@section('title', 'Главная')

@section('content')
    <h1>Добро пожаловать!</h1>
    <p>Это приветственная страница нашего сайта. Ниже список новостей.</p>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Дата</th>
            <th>Название</th>
            <th>Превью</th>
            <th>Краткое описание</th>
            <th>Описание</th>
        </tr>
        @foreach ($articles as $index => $article)
            <tr>
                <td>{{ $article['Дата'] }}</td>
                <td>{{ $article['Название'] }}</td>
                <td>
                    <a href="/gallery/{{ $index }}">
                        <img src="{{ asset($article['preview_image']) }}" width="150" alt="{{ $article['Название'] }}">
                    </a>
                </td>
                <td>{{ $article['Краткое описание'] }}</td>
                <td>{{ $article['Описание'] }}</td>
            </tr>
        @endforeach
    </table>
@endsection