<?php

use Illuminate\Support\Facades\Route;

Route::resource('/posts', \App\Http\controllers\PostController::class);
