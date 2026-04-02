<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategoriasSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            ['nombre' => 'Electrónica'],
            ['nombre' => 'Herramientas'],
            ['nombre' => 'Mobiliario'],
            ['nombre' => 'Equipos de oficina'],
            ['nombre' => 'Material didáctico'],
        ];

        DB::table('categorias')->insert($categorias);
    }
}
