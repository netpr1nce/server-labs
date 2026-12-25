<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function read(Request $request, string $id)
    {
        // Ищем только среди уведомлений текущего пользователя
        $notification = $request->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return redirect('/articles/' . $notification->data['article_id']);
    }
}