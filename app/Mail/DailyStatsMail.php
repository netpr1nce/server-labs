<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class DailyStatsMail extends Mailable
{
    public function __construct(public int $views, public int $comments)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Статистика сайта за день');
    }

    public function content(): Content
    {
        return new Content(view: 'mail.daily-stats');
    }
}