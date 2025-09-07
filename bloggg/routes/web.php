<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
/*
Route::get('/', function () {
    return "Hola desde la pagina de Inicio";
    //return view('welcome');
});

Route::get('/posts', [PostController::class, 'index']);


Route::get('/contacto', function () {
    return "Hola desde la pagina de Inicio";
}); */
/*
Route::match(['get', 'post'], '/contacto', function () {
    return "Hola desde la pagina de Contacto";
});


Route::get('/cursos/informacion', function () {
    return "Aqui podras encontrar toda la informacion de los cursos";
});


//===================================================================================================00
//Ruta con parametros
//===================================================================================================00

/*
//EJEMPLO 1 - Parametro obligatorio

Route::get('/cursos/{curso}', function ($curso) {
    return "Bienvenido al curso: $curso";
});


Route::get('/cursos/{id}', function ($id) {
    return "Bienvenido al curso: $id";
});



//EJEMPLO 2 - Validacion de parametros

Route::get('/cursos/{curso}', function ($curso) {
    return "Bienvenido al curso: $curso";
})->whereAlpha('curso'); //Valida que el parametro solo sea alfabetico





 
//EJEMPLO 1 - Parametro obligatorio
Route::get('/cursos/{curso}/{categoria}', function ($curso, $categoria) {
    return "Bienvenido al curso: $curso de la categoria: $categoria";
});


//EJEMPLO 2 - Parametro opcional
Route::get('/cursos/{curso}/{categoria}', function ($curso, $categoria = null) {
    if ($categoria) {
        return "Bienvenido al curso: $curso de la categoria: $categoria";
    } else {
        return "Bienvenido al curso: $curso";
    }
});

Route::get('/cursos/{curso}/{categoria}', function ($curso, $categoria) {
    return "Bienvenido al curso: $curso de la categoria: $categoria";
})->whereIn('curso', ['laravel', 'php', 'vue']); //Valida que el parametro curso solo sea uno de los valores del array

*/
//POSTS
Route::get('/', HomeController::class);

Route::prefix('posts')->name('posts.')->controller(PostController::class)->group(function () {
    route::get('/', 'index')->name('index');
    route::get('/create', 'create')->name('create');
    route::post('/', 'store')->name('store');
    route::get('/{posts}', 'show')->name('show');
    route::get('/{post}/edit', 'edit')->name('edit');
    route::put('/{post}', 'update')->name('update');
    route::delete('/{post}', 'destroy')->name('destroy');
});



/*
//Ruta para mostrar el listado de registros
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');

//Ruta para mostrar un formulario para crear un registro
Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');

//Ruta para guardar un nuevo registro
Route::post('/posts', [PostController::class, 'store'])->name('posts.store');

//Ruta para mostrar un registro elegido
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');

//Ruta para mostrar un formulario para editar un registro seleccionado
Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');

//Ruta para actualizar los datos de un registro
Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');

//Ruta para eliminar un registro seleccionado
Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
*/