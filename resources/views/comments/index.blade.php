@extends('layouts.app')

@section('title', 'Комментарии')

@section('content')
    <h1>Комментарии к статье «{{ $article->title }}»</h1>

    @forelse ($comments as $comment)
        <div class="border rounded p-2 mb-2">
            <strong>{{ $comment->user->name }}</strong>
            <small class="text-muted">{{ $comment->created_at }}</small>
            <p class="mb-0">{{ $comment->text }}</p>
        </div>
    @empty
        <p>Комментариев пока нет.</p>
    @endforelse

    <a href="/articles/{{ $article->id }}">← К статье</a>
@endsection