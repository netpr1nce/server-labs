@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
    <h1>Регистрация</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="/signin" method="POST">
        @csrf

        <p>
            <label>Имя<br>
                <input type="text" name="name" value="{{ old('name') }}">
            </label>
        </p>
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

        <button type="submit">Зарегистрироваться</button>
    </form>
@endsection