<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\GuestOnly;
use App\Http\Middleware\AuthOnly;

// Route::get('/', function () {
//     return view('welcome');

    Route::get('/', function () {
    return view('chatbot');
});

// Auth pages (guests only)
Route::get('/login',    fn() => view('login'))->middleware(GuestOnly::class);
Route::get('/register', fn() => view('login'))->middleware(GuestOnly::class);

// Chat page (must be logged in)
Route::get('/chat', fn() => view('chatbot'))->middleware(AuthOnly::class);

// Auth API
Route::post('/api/guest',    [AuthController::class, 'guest']);
Route::post('/api/login',    [AuthController::class, 'login']);
Route::post('/api/register', [AuthController::class, 'signup']);
Route::post('/api/logout',   [AuthController::class, 'logout']);
Route::get('/api/me',        [AuthController::class, 'me']);

// Root redirect
Route::get('/', function () {
    return session('user_id') ? redirect('/chat') : redirect('/login');
});

use App\Http\Controllers\ChatController;

Route::middleware('auth.only')->group(function () {
    Route::get('/api/chats',        [ChatController::class, 'index']);
    Route::get('/api/chats/{id}',   [ChatController::class, 'show']);
    Route::post('/api/chat',        [ChatController::class, 'chat']);
    Route::delete('/api/chats/{id}',[ChatController::class, 'destroy']);
});
