@extends('layouts.app')

@section('title', 'Новости')

@section('content')
    <h1>Новости</h1>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Дата</th>
            <th>Название</th>
            <th>Превью</th>
            <th>Краткое описание</th>
        </tr>
        @foreach ($articles as $article)
            <tr>
                <td>{{ $article->date }}</td>
                <td>{{ $article->title }}</td>
                <td><img src="{{ asset($article->preview_image) }}" width="120" alt=""></td>
                <td>{{ $article->short_description }}</td>
            </tr>
        @endforeach
    </table>
@endsection