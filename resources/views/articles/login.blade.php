@extends('layouts.app')

@section('title', 'Вход')

@section('content')
    <h1>Вход</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="/login" method="POST">
        @csrf

        <p>
            <label>Email<br>
                <input type="text" name="email" value="{{ old('email') }}">
            </label>
        </p>
        <p>
            <label>Пароль<br>
                <input type="password" name="password">
            </label>
        </p>

        <button type="submit">Войти</button>
    </form>
@endsection