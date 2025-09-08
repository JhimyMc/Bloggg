<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    // Muestra una lista de todos los posts
    public function index()
    {
        return "Hola desde la pagina de posts";
    }

    // Muestra el formulario para crear un nuevo post
    public function create()
    {
        return "Formulario para crear un nuevo post";
    }

    // Almacena un nuevo post en la base de datos
    public function store(Request $request)
    {
        return "El post ha sido guardado exitosamente.";
    }

    // Muestra los detalles de un post específico
    public function show($post)
    {
        return "Detalles del post: " . $post;
    }

    // Muestra el formulario para editar un post existente
    public function edit($post)
    {
        return "Formulario para editar el post: " . $post;
    }

    // Actualiza un post en la base de datos
    public function update(Request $request, $post)
    {
        return "El post " . $post . " ha sido actualizado.";
    }

    // Elimina un post de la base de datos
    public function destroy($post)
    {
        return "El post " . $post . " ha sido eliminado.";
    }
}
