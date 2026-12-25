<?php

namespace App\Mail;

use App\Models\Article;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewArticleMail extends Mailable
{
    use Queueable, SerializesModels;

    // В конструктор передаём статью, о которой пишем
    public function __construct(public Article $article)
    {
    }

    // Тема письма
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Добавлена новая статья: ' . $this->article->title,
        );
    }

    // Шаблон письма
    public function content(): Content
    {
        return new Content(
            view: 'mail.new-article',
        );
    }
}