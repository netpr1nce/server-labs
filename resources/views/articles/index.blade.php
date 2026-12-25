@extends('layouts.app')

@section('title', 'Новости')

@section('content')
    <h1>Новости</h1>

    @can('create', App\Models\Article::class)
        <p><a class="btn btn-primary" href="/articles/create">Создать новость</a></p>
    @endcan

    <table class="table table-bordered align-middle">
        <tr>
            <th>Дата</th>
            <th>Название</th>
            <th>Превью</th>
            <th>Краткое описание</th>
            <th>Действия</th>
        </tr>
        @foreach ($articles as $article)
            <tr>
                <td>{{ $article->date }}</td>
                <td>{{ $article->title }}</td>
                <td><img src="{{ asset($article->preview_image) }}" width="120" alt=""></td>
                <td>{{ $article->short_description }}</td>
                <td>
                    <a class="btn btn-sm btn-secondary" href="/articles/{{ $article->id }}">Открыть</a>

                    @can('update', $article)
                        <a class="btn btn-sm btn-warning" href="/articles/{{ $article->id }}/edit">Изменить</a>
                    @endcan

                    @can('delete', $article)
                        <form action="/articles/{{ $article->id }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Удалить новость?')">Удалить</button>
                        </form>
                    @endcan
                </td>
            </tr>
        @endforeach
    </table>

    {{ $articles->links() }}
@endsection