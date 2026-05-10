<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Videojuego;
use App\Models\Categoria;

class VideojuegoSeeder extends Seeder
{
    public function run(): void
    {
        $catAccion = Categoria::where('slug', 'accion')->first();
        $catAventura = Categoria::where('slug', 'aventura')->first();

        $juegos = [
            ['nombre' => 'Dota 2',              'imagen' => 'dota2.jpg',    'precio' => 75.00, 'genero' => 'MOBA',       'plataforma' => 'PC',         'destacado' => true, 'consola' => 'PC', 'categoria_id' => $catAccion->id, 'stock' => 50],
            ['nombre' => 'League of Legends',   'imagen' => 'Lolcito.jpg',  'precio' => 75.00, 'genero' => 'MOBA',       'plataforma' => 'PC',         'destacado' => true, 'consola' => 'PC', 'categoria_id' => $catAccion->id, 'stock' => 50],
            ['nombre' => 'Clash Royale',        'imagen' => 'l3.jpg',       'precio' => 75.00, 'genero' => 'Estrategia', 'plataforma' => 'Mobile',     'destacado' => false, 'consola' => 'Mobile', 'categoria_id' => $catAventura->id, 'stock' => 50],
            ['nombre' => 'Brawl Stars',         'imagen' => 'bibi.jpg',     'precio' => 75.00, 'genero' => 'Acción',     'plataforma' => 'Mobile',     'destacado' => true, 'consola' => 'Mobile', 'categoria_id' => $catAccion->id, 'stock' => 50],
            ['nombre' => 'Left 4 Dead 2',       'imagen' => 'lef.jpg',      'precio' => 75.00, 'genero' => 'Shooter',    'plataforma' => 'PC',         'destacado' => false, 'consola' => 'PC', 'categoria_id' => $catAccion->id, 'stock' => 50],
            ['nombre' => 'Fortnite',            'imagen' => 'fornite.jpg',  'precio' => 75.00, 'genero' => 'Battle Royale','plataforma' => 'Multi',    'destacado' => true, 'consola' => 'Multi', 'categoria_id' => $catAccion->id, 'stock' => 50],
            ['nombre' => 'Valorant',            'imagen' => 'valorant.jpg', 'precio' => 75.00, 'genero' => 'Shooter',    'plataforma' => 'PC',         'destacado' => true, 'consola' => 'PC', 'categoria_id' => $catAccion->id, 'stock' => 50],
            ['nombre' => 'Counter Strike 2',    'imagen' => 'counter.jpg',  'precio' => 75.00, 'genero' => 'Shooter',    'plataforma' => 'PC',         'destacado' => true, 'consola' => 'PC', 'categoria_id' => $catAccion->id, 'stock' => 50],
            ['nombre' => 'Fall Guys',           'imagen' => 'fall.jpg',     'precio' => 75.00, 'genero' => 'Party',      'plataforma' => 'Multi',      'destacado' => false, 'consola' => 'Multi', 'categoria_id' => $catAventura->id, 'stock' => 50],
            ['nombre' => 'Budokai Tenkaichi 4', 'imagen' => 'budokai.jpg',  'precio' => 75.00, 'genero' => 'Pelea',      'plataforma' => 'PS5/Xbox',   'destacado' => false, 'consola' => 'PS5', 'categoria_id' => $catAccion->id, 'stock' => 50],
            ['nombre' => 'Resident Evil 4',     'imagen' => 'resident.jpg', 'precio' => 75.00, 'genero' => 'Survival',   'plataforma' => 'Multi',      'destacado' => false, 'consola' => 'PS5', 'categoria_id' => $catAccion->id, 'stock' => 50],
            ['nombre' => 'Pokémon GO',          'imagen' => 'pokemon.jpg',  'precio' => 75.00, 'genero' => 'RPG',        'plataforma' => 'Mobile',     'destacado' => false, 'consola' => 'Mobile', 'categoria_id' => $catAventura->id, 'stock' => 50],
        ];

        foreach ($juegos as $juego) {
            Videojuego::updateOrCreate(['nombre' => $juego['nombre']], array_merge($juego, [
                'descripcion' => 'Disfruta de ' . $juego['nombre'] . ' con la mejor experiencia gaming.',
                'activo' => true,
            ]));
        }
    }
}
