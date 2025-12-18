<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $articles = Article::query()
            ->where('en_ligne', true)
            ->with(['editeur', 'rythme', 'accessibilite', 'conclusion'])
            ->orderByDesc('created_at')
            ->limit(4)
            ->get();

        return view('welcome', compact('articles'));
    }

    public function contributors()
    {
        $users = User::all();
        return view('contributors', compact('users'));
    }
}
