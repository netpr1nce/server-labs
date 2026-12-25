<?php

namespace App\Jobs;

use App\Mail\NewArticleMail;
use App\Models\Article;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class VeryLongJob implements ShouldQueue
{
    use Queueable;

    // Статью передаём в конструктор, при постановке в очередь она сериализуется
    public function __construct(public Article $article)
    {
    }

    // Это выполняет воркер в фоне
    public function handle(): void
    {
        // Получатели: все пользователи с ролью модератора
        $moderators = User::whereHas('role', function ($query) {
            $query->where('name', 'moderator');
        })->get();

        if ($moderators->isNotEmpty()) {
            Mail::to($moderators)->send(new NewArticleMail($this->article));
        }
    }
}