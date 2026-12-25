@extends('layouts.app')

@section('title', 'Доступ запрещён')

@section('content')
    <h1>403: доступ запрещён</h1>
    <div class="alert alert-danger">
        {{ $exception->getMessage() ?: 'У вас нет прав для этого действия.' }}
    </div>
    <p><a href="/">На главную</a></p>
@endsection 