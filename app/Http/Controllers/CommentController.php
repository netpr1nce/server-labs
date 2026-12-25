<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    // Добавление комментария: он сразу попадает на модерацию
    public function store(Request $request, Article $article)
    {
        Gate::authorize('create', Comment::class);

        $validated = $request->validate([
            'text' => 'required|string|max:1000',
        ]);

        $article->comments()->create([
            'user_id'     => $request->user()->id,
            'text'        => $validated['text'],
            'is_approved' => false,
        ]);

        return back()->with('success', 'Комментарий отправлен и ожидает модерации.');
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

    // Удаление комментария (из ЛР7)
    public function destroy(Comment $comment)
    {
        Gate::authorize('delete', $comment);

        $comment->delete();
        Cache::forget("article.{$comment->article_id}");
        return back()->with('success', 'Комментарий удалён');
    }
}