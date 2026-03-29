<?php

use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/act1', function () {
    return User::with('posts')->get();
});

Route::get('/act2', function () {
    return Post::with('user')->get();
});

