<?php

namespace App\Console\Commands;

use App\Mail\DailyStatsMail;
use App\Models\ArticleView;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendDailyStats extends Command
{
    protected $signature = 'stats:send';

    protected $description = 'Отправить модераторам статистику за день';

    public function handle(): void
    {
        $views = ArticleView::whereDate('created_at', today())->count();
        $comments = Comment::whereDate('created_at', today())->count();

        $moderators = User::whereHas('role', fn ($q) => $q->where('name', 'moderator'))->get();

        if ($moderators->isNotEmpty()) {
            Mail::to($moderators)->send(new DailyStatsMail($views, $comments));
        }

        $this->info("Просмотры: $views, комментарии: $comments");
    }
}