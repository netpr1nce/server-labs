<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
</head>
<body>
    <h2>Добавлена новая статья</h2>

    <p><strong>{{ $article->title }}</strong></p>
    <p>Дата: {{ $article->date }}</p>
    <p>{{ $article->short_description }}</p>

    <p><a href="{{ url('/articles/' . $article->id) }}">Открыть статью</a></p>
</body>
</html>