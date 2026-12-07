<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Nosotroscontroller extends Controller
{
    public function index()
{
     $nombreProyecto= 'Sweety Bites';
        
        $descripción= '';

        return view('nosotros', [ 
            'nombreProyecto'=> $nombreProyecto,
            'descripción'=> $descripción
        ]);

}
}
