<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Contactocontroller extends Controller
{
    public function index()
    {
        $nombreProyecto= 'Sweety Bites';
        
        $contact= [
            '+57 3259413204',
            'SweetyBites@gmail.com',
            'Cali,colombia'
        ];
    
        return view('contacto', [ 
            'nombreProyecto'=> $nombreProyecto,
            'contact'=> $contact
        ]);
    }
}