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
       $Todos = DB::table('categorias')->updateOrInsert([
        'nombre' => 'Todos',
       ]);
       $Todos = DB::table('categorias')->where('nombre', 'Todos')->value('id');

       DB::table('productos')->updateOrInsert(['nombre' => 'Fresas con crema'],
       [
        'categoria_Id' => $Todos,
        'nombre' => 'Fresas con crema',
        'precio' => 30000,
        'imagen' => 'lupa.png', 
       ]);

    }
}
