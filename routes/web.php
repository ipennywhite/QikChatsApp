<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');    

Route::get('/', [ChatController::class, 'index']);

// Custom Auth routes
Route::get('/register', [UserController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [UserController::class, 'register'])->name('register');

Route::get('/login', [UserController::class, 'showLoginForm'])->name('login');
Route::post('/login', [UserController::class, 'login'])->name('login.submit');

// Ends the user's session (POST) and redirects to the logout confirmation page (GET)
Route::post('/logout', [UserController::class, 'logout'])->name('logout');
Route::get('/logged-out', [UserController::class, 'loggedOut'])->name('logged-out');

// chat routes
Route::get('/chats', [ChatController::class, 'index'])->name('chats.index');
// Search routes
Route::get('/chats/search', [ChatController::class, 'search'])->name('chats.search');
Route::get('/chats/create', [ChatController::class, 'create'])->name('chats.create');
Route::post('/chats', [ChatController::class, 'store'])->name('chats.store');
Route::get('/chats/{chat}', [ChatController::class, 'show'])->name('chats.show');
Route::get('/chats/{chat}/edit', [ChatController::class, 'edit'])->name('chats.edit');
Route::put('/chats/{chat}', [ChatController::class, 'update'])->name('chats.update');
Route::delete('/chats/{chat}', [ChatController::class, 'destroy'])->    name('chats.destroy');

// Search routes
Route::get('/chats/search', [ChatController::class, 'search'])->name('chats.search');

// Category routes
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');




//Comment routes
Route::post('/chats/{chat}/comments', [CommentController::class, 'store'])->name('comments.store');
Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
Route::get('/comments/{comment}/edit', [CommentController::class, 'edit'])->name('comments.edit');
Route::put('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
