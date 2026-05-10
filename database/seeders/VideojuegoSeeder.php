<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Videojuego;
use App\Models\Categoria;
use App\Models\Plataforma;

class VideojuegoSeeder extends Seeder
{
    public function run(): void
    {
        $catAccion = Categoria::where('slug', 'accion')->first();
        $catAventura = Categoria::where('slug', 'aventura')->first();
        $plataformas = Plataforma::pluck('id', 'abreviatura');

        $juegos = [
            ['nombre' => 'Dota 2',              'imagen' => 'dota2.jpg',    'precio' => 75.00, 'genero' => 'MOBA',         'destacado' => true,  'plataforma_id' => $plataformas['PC'] ?? null,  'categoria_id' => $catAccion?->id,   'stock' => 50],
            ['nombre' => 'League of Legends',   'imagen' => 'Lolcito.jpg',  'precio' => 75.00, 'genero' => 'MOBA',         'destacado' => true,  'plataforma_id' => $plataformas['PC'] ?? null,  'categoria_id' => $catAccion?->id,   'stock' => 50],
            ['nombre' => 'Clash Royale',        'imagen' => 'l3.jpg',       'precio' => 75.00, 'genero' => 'Estrategia',   'destacado' => false, 'plataforma_id' => null,               'categoria_id' => $catAventura?->id, 'stock' => 50],
            ['nombre' => 'Brawl Stars',         'imagen' => 'bibi.jpg',     'precio' => 75.00, 'genero' => 'Acción',       'destacado' => true,  'plataforma_id' => null,               'categoria_id' => $catAccion?->id,   'stock' => 50],
            ['nombre' => 'Left 4 Dead 2',       'imagen' => 'lef.jpg',      'precio' => 75.00, 'genero' => 'Shooter',      'destacado' => false, 'plataforma_id' => $plataformas['PC'] ?? null,  'categoria_id' => $catAccion?->id,   'stock' => 50],
            ['nombre' => 'Fortnite',            'imagen' => 'fornite.jpg',  'precio' => 75.00, 'genero' => 'Battle Royale','destacado' => true,  'plataforma_id' => null,               'categoria_id' => $catAccion?->id,   'stock' => 50],
            ['nombre' => 'Valorant',            'imagen' => 'valorant.jpg', 'precio' => 75.00, 'genero' => 'Shooter',      'destacado' => true,  'plataforma_id' => $plataformas['PC'] ?? null,  'categoria_id' => $catAccion?->id,   'stock' => 50],
            ['nombre' => 'Counter Strike 2',    'imagen' => 'counter.jpg',  'precio' => 75.00, 'genero' => 'Shooter',      'destacado' => true,  'plataforma_id' => $plataformas['PC'] ?? null,  'categoria_id' => $catAccion?->id,   'stock' => 50],
            ['nombre' => 'Fall Guys',           'imagen' => 'fall.jpg',     'precio' => 75.00, 'genero' => 'Party',        'destacado' => false, 'plataforma_id' => null,               'categoria_id' => $catAventura?->id, 'stock' => 50],
            ['nombre' => 'Budokai Tenkaichi 4', 'imagen' => 'budokai.jpg',  'precio' => 75.00, 'genero' => 'Pelea',        'destacado' => false, 'plataforma_id' => $plataformas['PS5'] ?? null, 'categoria_id' => $catAccion?->id,   'stock' => 50],
            ['nombre' => 'Resident Evil 4',     'imagen' => 'resident.jpg', 'precio' => 75.00, 'genero' => 'Survival',     'destacado' => false, 'plataforma_id' => $plataformas['PS5'] ?? null, 'categoria_id' => $catAccion?->id,   'stock' => 50],
            ['nombre' => 'Pokémon GO',          'imagen' => 'pokemon.jpg',  'precio' => 75.00, 'genero' => 'RPG',          'destacado' => false, 'plataforma_id' => null,               'categoria_id' => $catAventura?->id, 'stock' => 50],
        ];

        foreach ($juegos as $juego) {
            Videojuego::updateOrCreate(['nombre' => $juego['nombre']], array_merge($juego, [
                'descripcion' => 'Disfruta de ' . $juego['nombre'] . ' con la mejor experiencia gaming.',
                'activo' => true,
            ]));
        }
    }
}
