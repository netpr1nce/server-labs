<?php

namespace App\Http\Controllers;

class MainController extends Controller
{
    private function getArticles(): array
    {
        $json = file_get_contents(public_path('articles.json'));
        return json_decode($json, true);
    }

    public function index()
    {
        return view('home', ['articles' => $this->getArticles()]);
    }

    public function gallery($id)
    {
        $articles = $this->getArticles();
        $article = $articles[$id] ?? abort(404);

        return view('gallery', ['article' => $article]);
    }
}