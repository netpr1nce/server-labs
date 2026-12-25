@extends('layouts.app')

@section('title', $article->title)

@section('content')
    <h1>{{ $article->title }}</h1>
    <p><em>{{ $article->date }}</em></p>

    <img src="{{ asset($article->full_image) }}" style="max-width:100%" alt="">

    <h3>{{ $article->short_description }}</h3>
    <p>{{ $article->description }}</p>

    <hr>
    <h4>Комментарии ({{ $article->comments->count() }})</h4>

    @forelse ($article->comments as $comment)
        <div class="border rounded p-2 mb-2">
            <strong>{{ $comment->user->name }}</strong>
            <small class="text-muted">{{ $comment->created_at }}</small>
            <p class="mb-1">{{ $comment->text }}</p>

            @can('update-comment', $comment)
                <a class="btn btn-sm btn-warning" href="/comments/{{ $comment->id }}/edit">Изменить</a>
            @endcan

            @can('delete-comment', $comment)
                <form action="/comments/{{ $comment->id }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Удалить</button>
                </form>
            @endcan
        </div>
    @empty
        <p>Комментариев пока нет.</p>
    @endforelse

    @auth
        <form action="/articles/{{ $article->id }}/comments" method="POST" class="mt-3">
            @csrf
            @error('text')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
            <p class="text-muted">Новый комментарий появится на странице после проверки модератором.</p>
            <textarea name="text" rows="3" class="form-control mb-2" placeholder="Ваш комментарий">{{ old('text') }}</textarea>
            <button type="submit" class="btn btn-primary">Отправить</button>
        </form>
    @else
        <p><a href="/login">Войдите</a>, чтобы оставить комментарий.</p>
    @endauth

    <p class="mt-3"><a href="/articles">← К списку</a></p>
@endsection