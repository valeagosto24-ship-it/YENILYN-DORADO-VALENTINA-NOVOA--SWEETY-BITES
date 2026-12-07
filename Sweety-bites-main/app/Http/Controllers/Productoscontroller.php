<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Productoscontroller extends Controller
{
     public function index()
    {  
        $nombreProductos= 'DELI';

        $productos= [
        'Postre de tres leches',
        'Postre de granola',
        'Pudin de chocolate',
        'Fresas con crema',
        'Especial de chocolate',
     ];

        $modulos= [
            'Todos',
            'Fríos',
            'Chocolate',
            'frutas',
        ];

        return view('productos', [
            'nombreProductos'=> $nombreProductos,
            'productos'=> $productos,
            'modulos'=> $modulos       
            
    ]);
    }
}
