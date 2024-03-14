<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

// Route::prefix('posts')
//     ->controller(PostController::class)
//     ->group(function () {

//     });

Route::resource('posts', PostController::class);
