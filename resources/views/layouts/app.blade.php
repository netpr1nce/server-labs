<!DOCTYPE html>
<html lang="ru">
<head>
    @vite('resources/js/app.js')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Мой сайт')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: sans-serif; margin: 0; }
        header, footer { background: #333; color: #fff; padding: 15px 30px; }
        nav a { color: #fff; margin-right: 20px; text-decoration: none; }
        nav a:hover { text-decoration: underline; }
        main { padding: 30px; min-height: 70vh; }
        
    </style>
</head>
<body>
    <header>
        <nav>
    <a href="/">Главная</a>
    <a href="/about">О нас</a>
    <a href="/contacts">Контакты</a>
    <a href="/articles">Новости</a>

    @can('create', App\Models\Article::class)
        <a href="/articles/create">Создать новость</a>
    @endcan
    
    @can('moderate', App\Models\Comment::class)
    <a href="/comments/moderation">Модерация комментариев</a>
    @endcan

    @auth
        <details style="display:inline-block; position:relative; margin-right:20px">
            <summary style="cursor:pointer">
                Уведомления ({{ auth()->user()->unreadNotifications->count() }})
            </summary>
            <div style="position:absolute; z-index:100; width:300px; background:#fff; border:1px solid #ccc; padding:10px">
                @forelse (auth()->user()->unreadNotifications as $notification)
                    <a href="/notifications/{{ $notification->id }}" style="display:block; color:#000; margin:5px 0">
                        {{ $notification->data['title'] }}
                    </a>
                @empty
                    <span style="color:#000">Новых уведомлений нет</span>
                @endforelse
            </div>
        </details>
        <form action="/logout" method="POST" style="display:inline">
            @csrf
            <button type="submit" style="background:none;border:none;color:#fff;cursor:pointer;font-size:inherit">Выход ({{ auth()->user()->name }})</button>
        </form>
    @else
        <a href="/signin">Регистрация</a>
        <a href="/login">Вход</a>
    @endauth
        </nav>
    </header>
    <div id="app"></div>
    <main>
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')
    </main>

    <footer>
        Кузьмин Артем Кириллович, группа 251-321
    </footer>
</body>
</html>