@extends('layouts.app')

@section('title', 'Создать новость')

@section('content')
    <h1>Создать новость</h1>

    <form action="/articles" method="POST">
        @csrf
        @include('articles._form', ['article' => null])
    </form>
@endsection