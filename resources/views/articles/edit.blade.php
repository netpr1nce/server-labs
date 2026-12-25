@extends('layouts.app')

@section('title', 'Редактировать новость')

@section('content')
    <h1>Редактировать новость</h1>

    <form action="/articles/{{ $article->id }}" method="POST">
        @csrf
        @method('PUT')
        @include('articles._form')
    </form>
@endsection