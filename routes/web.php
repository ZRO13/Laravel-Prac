<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/hi', function () {
    return view('change-password');
});


Route::get('/formulario', function () {
    return view('formulario');
})->name('formulario');

Route::post('/formulario', function (Request $request) {
    // Aquí puedes guardar los datos, enviarlos por correo, etc.
    return redirect()->route('formulario')->with('mensaje', 'Formulario enviado correctamente.');
})->name('formulario.enviar');
