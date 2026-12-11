<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

    // Crea las categorías principales

       $Todos = DB::table('categorias')->updateOrInsert([
        'nombre' => 'Todos',

       ]);
       $Todos = DB::table('categorias')->where('nombre', 'Todos')->value('id');

       $frios = DB::table('categorias')->updateOrInsert([
        'nombre' => 'frios',

       ]);
       $frios = DB::table('categorias')->where('nombre', 'frios')->value('id');
       
       $chocolate = DB::table('categorias')->updateOrInsert([
        'nombre' => 'chocolate',

       ]);
        $chocolate = DB::table('categorias')->where('nombre', 'chocolate')->value('id');

        $frutas = DB::table('categorias')->updateOrInsert([
        'nombre' => 'frutas',

       ]);

        $frutas = DB::table('categorias')->where('nombre', 'frutas')->value('id');


       DB::table('productos')->updateOrInsert(['nombre' => 'Fresas con crema'],
       [
        'categoria_id' => $Todos,
        'nombre' => 'Fresas con crema',
        'precio' => 30000,
        'imagen' => 'lupa.png', 
       ]);

       DB::table('productos')->updateOrInsert(['nombre' => 'Pudin de chocolate'],
       [
        'categoria_id' => $Todos,
        'nombre' => 'Pudin de chocolate',
        'precio' => 35000,
        'imagen' => 'Pudin.jpg', 
       ]);

       DB::table('productos')->updateOrInsert(['nombre' => 'Postre de tres leches'],
       [
        'categoria_id' => $Todos, 
        'nombre' => 'Postre de tres leches',
        'precio' => 25000,
        'imagen' => 'Milk.jpg', 
       ]);

       DB::table('productos')->updateOrInsert(['nombre' => 'Postre de granola'],
       [
        'categoria_id' => $Todos, 
        'nombre' => 'Postre de granola',
        'precio' => 35000,
        'imagen' => 'Granola.jpg', 
       ]);

       DB::table('productos')->updateOrInsert(['nombre' => 'Especial de chocolate'],
       [
        'categoria_id' => $Todos,
        'nombre' => 'Especial de chocolate',
        'precio' => 37000,
        'imagen' => 'Choco.jpg', 
       ]);

    }
}
