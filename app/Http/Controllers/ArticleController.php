<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use App\Events\NewArticleEvent;
use App\Jobs\VeryLongJob;
use App\Mail\NewArticleMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Notifications\NewArticleNotification;
use Illuminate\Support\Facades\Notification;

class ArticleController extends Controller
{
    private function rules(): array
    {
        return [
            'date'              => 'required|date',
            'title'             => 'required|string|max:255',
            'preview_image'     => 'required|in:preview.jpg,preview_2.jpg',
            'full_image'        => 'required|in:full.jpeg,full_2.jpeg',
            'short_description' => 'required|string|max:500',
            'description'       => 'required|string',
        ];
    }

    public function index(Request $request)
    {
        Gate::authorize('view-articles');
        $page = (int) $request->query('page', 1);

        $articles = Cache::remember("articles.page.$page", 3600, function () {
            return Article::orderByDesc('date')->paginate(6);
        });

        return view('articles.index', ['articles' => $articles]);
    }

    public function create()
    {
        Gate::authorize('create', Article::class);

        return view('articles.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Article::class);

        $article = Article::create($request->validate($this->rules()));

        // ЛР13: очищаем кеш всех страниц списка
        $pages = (int) ceil(Article::count() / 6);

        for ($page = 1; $page <= $pages; $page++) {
            Cache::forget("articles.page.$page");
        }

        // ЛР10: письмо через очередь
        VeryLongJob::dispatch($article);

        // ЛР11: push-уведомление
        NewArticleEvent::dispatch($article);

        // ЛР12: уведомления читателям
        $readers = User::where('id', '!=', $request->user()->id)
            ->whereDoesntHave('role', fn ($query) => $query->where('name', 'moderator'))
            ->get();

        Notification::send($readers, new NewArticleNotification($article));

        return redirect('/articles')->with('success', 'Новость создана');
    }

    public function show(Article $article)
    {   
        Gate::authorize('view-article', $article);
        $article = Cache::rememberForever("article.{$article->id}", function () use ($article) {
            return $article->load(['comments' => function ($query) {
                $query->where('is_approved', true)->with('user:id,name');
            }]);
        });

        return view('articles.show', ['article' => $article]);
    }

    public function edit(Article $article)
    {
        Gate::authorize('update', $article);

        return view('articles.edit', ['article' => $article]);
    }

    public function update(Request $request, Article $article)
    {
        Gate::authorize('update', $article);

        $article->update($request->validate($this->rules())); Cache::flush();

        return redirect('/articles')->with('success', 'Новость обновлена');
    }

    public function destroy(Article $article)
    {
        Gate::authorize('delete', $article);

        $article->delete(); Cache::flush();

        return redirect('/articles')->with('success', 'Новость удалена');
    }
}