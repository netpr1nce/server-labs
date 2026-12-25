<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CommentPolicy
{
    // Добавлять комментарии может любой вошедший пользователь
    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Comment $comment): Response
    {
        return $user->isModerator()
            ? Response::allow()
            : Response::deny('Редактировать комментарии может только модератор.');
    }

    public function delete(User $user, Comment $comment): Response
    {
        return $user->isModerator()
            ? Response::allow()
            : Response::deny('Удалять комментарии может только модератор.');
    }
    public function moderate(User $user): Response
    {
        return $user->isModerator()
            ? Response::allow()
            : Response::deny('Модерировать комментарии может только модератор.');
    }
}