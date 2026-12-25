@extends('layouts.app')

@section('title', 'Редактирование комментария')

@section('content')
    <h1>Редактирование комментария</h1>

    <form action="/comments/{{ $comment->id }}" method="POST">
        @csrf
        @method('PUT')
        @error('text')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror
        <textarea name="text" rows="4" class="form-control mb-2">{{ old('text', $comment->text) }}</textarea>
        <button class="btn btn-primary">Сохранить</button>
        <a href="/articles/{{ $comment->article_id }}" class="btn btn-secondary">Отмена</a>
    </form>
@endsection