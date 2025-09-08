<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Ruta principal para el Home
Route::get('/', HomeController::class);

// Rutas de Bienvenida para cada módulo (según la consigna 3.1)
// Módulo 1: Posts
Route::get('/posts-bienvenida', function () {
    return "Bienvenido a la interfaz de gestión de posts.";
});

// Módulo 2: Comments (sin controlador)
Route::get('/comments-bienvenida', function () {
    return "Bienvenido a la interfaz de gestión de comentarios.";
});

// Rutas para el módulo de 'Posts'
// SOLUCION es que la ruta para 'create' esté ANTES de la ruta para 'show'
Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
