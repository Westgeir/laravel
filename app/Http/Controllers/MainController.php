<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;

class MainController extends Controller
{
    public function index()
    {
        $news = json_decode(File::get(public_path('data/news.json')), true);

        return view('pages.home', ['news' => $news]);
    }

    public function gallery(string $slug)
    {
        $news = collect(json_decode(File::get(public_path('data/news.json')), true));
        $item = $news->firstWhere('slug', $slug);

        abort_unless($item, 404);

        return view('pages.gallery', ['item' => $item]);
    }
}
