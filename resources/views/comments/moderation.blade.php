@extends('layouts.app')

@section('title', 'Модерация комментариев')

@section('content')
    <h1>Модерация комментариев</h1>

    @forelse ($comments as $comment)
        <div class="border rounded p-3 mb-3">
            <p class="mb-1">
                <strong>{{ $comment->user->name }}</strong>
                <small class="text-muted">{{ $comment->created_at }}</small>
            </p>
            <p class="mb-1">
                К новости:
                <a href="/articles/{{ $comment->article->id }}">{{ $comment->article->title }}</a>
            </p>
            <p>{{ $comment->text }}</p>

            <form action="/comments/{{ $comment->id }}/approve" method="POST" style="display:inline">
                @csrf
                <button class="btn btn-sm btn-success">Принять</button>
            </form>

            <form action="/comments/{{ $comment->id }}/reject" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger">Отклонить</button>
            </form>
        </div>
    @empty
        <p>Новых комментариев на модерации нет.</p>
    @endforelse
@endsection