<?php

namespace App\Providers;

use Illuminate\Auth\Access\Response;
use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use App\Policies\ArticlePolicy;
use App\Policies\CommentPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Регистрация политик
        Gate::policy(Article::class, ArticlePolicy::class);
        Gate::policy(Comment::class, CommentPolicy::class);

        // Хук шлюза: проверяется раньше всех остальных правил.
        // Модератору разрешено всё, остальным решает политика.
        Gate::before(function (User $user, string $ability) {
            Gate::define('view-articles', fn (?User $user) => true);
            Gate::define('view-article', fn (?User $user, Article $article) => true);
            Gate::define('add-comment', fn (User $user) => true);
            Gate::define('update-comment', fn (User $user, Comment $comment) =>
                $user->id === $comment->user_id
                    ? Response::allow()
                    : Response::deny('Редактировать комментарий может только его автор или модератор.'));

            Gate::define('delete-comment', fn (User $user, Comment $comment) =>
                $user->id === $comment->user_id
                    ? Response::allow()
                    : Response::deny('Удалить комментарий может только его автор или модератор.'));
            if ($user->isModerator()) {
                return true;
            }

            return null;
        });
    }
}