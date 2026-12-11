<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class Sesioncontroller extends Controller
{
    //Muestra el formulario de inicio de sesión, es decir, lo que se va a ver por medio del archivo blade.php
    public function mostrar()
{
    return view('sesion');
}

    public function ingresar(Request $request)
{
    // Muestra los requisitos, ejemplo, cédula solo son números y la contraseña es obligatoria.
    $request->validate([
        'cedula'   => 'required|numeric|digits_between:6,10',
        'password' => 'required|min:8|max:50',
    ], [
        'required'       => 'El campo :attribute es obligatorio.',
        'numeric'        => 'La cédula debe contener solo números.',
        'digits_between' => 'La cédula debe tener entre :min y :max dígitos.',
        'min'            => 'La contraseña debe tener al menos :min caracteres.',
        'max'            => 'El campo :attribute no puede superar :max caracteres.',
    ]);

    if (Auth::attempt(($request->only('cedula', 'password')))) {
        $request->session()->regenerate();
        return redirect()->intended('/inicio');
    }

    return back()
    ->withErrors(['cedula' => 'cedula o contraseña incorrecta.'])
    ->onlyInput('cedula');
}
}