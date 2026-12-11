<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;

class Productoscontroller extends Controller
{
     public function index()
    {  
    
        $productos= Producto::all();
        $categorias=Categoria::all();
        return view('productos' , compact('productos', 'categorias'));
    }
}
