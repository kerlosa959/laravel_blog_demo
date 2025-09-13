<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {

        $posts = Post::orderBy('created_at', 'desc')->get()->take(10);


        return view('index', compact('posts'));
    }
}
