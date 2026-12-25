<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function index(Article $article)
    {
        $comments = $article->comments()->where('is_approved', true)->with('user')->latest()->get();

        return view('comments.index', ['article' => $article, 'comments' => $comments]);
    }

    public function store(Request $request, Article $article)
    {
        Gate::authorize('add-comment');

        $validated = $request->validate(['text' => 'required|string|max:1000']);

        $article->comments()->create([
            'user_id'     => $request->user()->id,
            'text'        => $validated['text'],
            'is_approved' => false,
        ]);

        return back()->with('success', 'Комментарий отправлен и ожидает модерации.');
    }

    public function show(Comment $comment)
    {
        return redirect('/articles/' . $comment->article_id);
    }

    public function edit(Comment $comment)
    {
        Gate::authorize('update-comment', $comment);

        return view('comments.edit', ['comment' => $comment]);
    }

    public function update(Request $request, Comment $comment)
    {
        Gate::authorize('update-comment', $comment);

        $comment->update($request->validate(['text' => 'required|string|max:1000']));

        Cache::forget("article.{$comment->article_id}");

        return redirect('/articles/' . $comment->article_id)->with('success', 'Комментарий обновлён');
    }

    public function destroy(Comment $comment)
    {
        Gate::authorize('delete-comment', $comment);

        $comment->delete();

        Cache::forget("article.{$comment->article_id}");

        return back()->with('success', 'Комментарий удалён');
    }

    // Страница модерации: только непринятые комментарии
    public function moderation()
    {
        Gate::authorize('moderate', Comment::class);

        $comments = Comment::where('is_approved', false)
            ->with(['user', 'article'])
            ->latest()
            ->get();

        return view('comments.moderation', ['comments' => $comments]);
    }

    // Принять комментарий
    public function approve(Comment $comment)
    {
        Gate::authorize('moderate', Comment::class);

        $comment->update(['is_approved' => true]);
        Cache::forget("article.{$comment->article_id}");

        return back()->with('success', 'Комментарий принят.');
    }

    // Отклонить комментарий (удаляется)
    public function reject(Comment $comment)
    {
        Gate::authorize('moderate', Comment::class);

        $comment->delete();
        Cache::forget("article.{$comment->article_id}");
        return back()->with('success', 'Комментарий отклонён.');
    }
}