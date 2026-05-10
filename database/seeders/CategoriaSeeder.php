<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Categoria;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categorias = [
            ['nombre' => 'Acción', 'slug' => 'accion', 'descripcion' => 'Juegos de mucha adrenalina'],
            ['nombre' => 'Aventura', 'slug' => 'aventura', 'descripcion' => 'Explora mundos épicos'],
            ['nombre' => 'RPG', 'slug' => 'rpg', 'descripcion' => 'Juegos de rol y estrategia'],
            ['nombre' => 'Deportes', 'slug' => 'deportes', 'descripcion' => 'Simuladores deportivos'],
        ];

        foreach ($categorias as $cat) {
            Categoria::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
