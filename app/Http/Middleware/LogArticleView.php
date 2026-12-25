<?php

namespace App\Http\Middleware;

use App\Models\ArticleView;
use Closure;
use Illuminate\Http\Request;

class LogArticleView
{
    public function handle(Request $request, Closure $next)
    {
        ArticleView::create(['url' => $request->path()]);

        return $next($request);
    }
}