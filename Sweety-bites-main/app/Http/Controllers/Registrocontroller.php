<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Registrocontroller extends Controller
{ 
    //Muestra el formulario de registro vacío
    public function mostrar()
    {
        return view('registro');
    }

    //Recibe los datos y los valida antes de aceptarlos
    public function guardar(Request $request)
    {
        //Son las reglas de validación de cada campo 
        $request->validate([
            'nombres'    => 'required|max:50|regex:/^[\pL\s]+$/u', 
            'apellidos'  => 'required|max:50|regex:/^[\pL\s]+$/u',
            'cedula'     => 'required|numeric|digits_between:6,10', 
            'correo'     => 'required|email|max:60',               
            'nacimiento' => 'required|date|before:today',           
            'password'   => 'required|min:8|confirmed',             
        ], [
            'required'  => 'El campo :attribute es obligatorio.',
            'max'       => 'El campo :attribute no puede superar :max caracteres.',
            'min'       => 'El campo :attribute debe tener al menos :min caracteres.',
            'email'     => 'Escribe un correo válido.',
            'numeric'   => 'El campo :attribute debe contener solo números.',
            'digits_between' => 'La cédula debe tener entre :min y :max dígitos.',
            'regex'     => 'El campo :attribute solo admite letras.',
            'before'    => 'La fecha debe ser anterior a hoy.',
            'confirmed' => 'Las contraseñas no coinciden.',
        ]);

        return back()->with('exito', 'Registro exitoso');
    }

}
