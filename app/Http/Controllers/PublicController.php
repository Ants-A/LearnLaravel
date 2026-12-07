<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function index(): View
    {
        return view('welcome', ['posts' => Post::latest()->paginate(20)]);
    }

    public function show(Post $post): View
    {
        return view('posts.show', compact('post'));
    }

    public function buttons(): View
    {
        return view('buttons');
    }
}
