<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InicioController extends Controller
{
    public function index()
    {
        $nombreProyecto= '';
        
        $descripción= 'Postres artesanales, frescos y personalizados para cada antojo y ocasión especial.';

        $produc= [
        'Postre de tres leches',
        'Postre de granola',
        'Pudin de chocolate'
        ];

        return view ('inicio', [
            'nombreProyecto'=> $nombreProyecto,
            'descripción'=> $descripción,
            'produc'=> $produc
        ]);

    }
}