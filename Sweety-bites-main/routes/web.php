<?php

use App\Http\Controllers\Contactocontroller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\Nosotroscontroller;
use App\Http\Controllers\Productoscontroller;
use App\Http\Controllers\Registrocontroller;
use App\Http\Controllers\Sesioncontroller;

//Son las rutas del módulo de registro, es importante porque permite las conexiones entre view y controller

Route::get('/', function () {
    return view('welcome');
});

route::get ('/inicio', [InicioController::class, 'index']);

route::get('/productos', [Productoscontroller::class, 'index']) ->name('productos');

route::get('/nosotros', [Nosotroscontroller::class, 'index']) ->name('nosotros');

route::get('/contacto', [Contactocontroller::class, 'index']) ->name('contacto');

route::get('/registro', [Registrocontroller::class, 'mostrar']) ->name('registro');

route::post('registro', [Registrocontroller::class, 'guardar']) ->name('registro.guardar');

route::get('/iniciosesion', [Sesioncontroller::class, 'mostrar']) ->name('iniciosesion');

route::post('/iniciosesion', [Sesioncontroller::class, 'ingresar']) ->name('iniciosesion.in');