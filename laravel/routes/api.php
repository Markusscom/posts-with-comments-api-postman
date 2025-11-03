<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;

Route::apiResource('posts', PostController::class);

Route::apiResource('posts.comments', CommentController::class)->shallow();