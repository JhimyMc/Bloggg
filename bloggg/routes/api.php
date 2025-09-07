<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/holla-mundo', function (Request $request) {
    return response()->json(['message' => 'Holla Mundo']);
});
