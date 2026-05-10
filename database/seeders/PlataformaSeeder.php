<?php

namespace Database\Seeders;

use App\Models\Plataforma;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PlataformaSeeder extends Seeder
{
    public function run(): void
    {
        $plataformas = [
            ['nombre' => 'PC', 'abreviatura' => 'PC'],
            ['nombre' => 'PlayStation 5', 'abreviatura' => 'PS5'],
            ['nombre' => 'Xbox Series X', 'abreviatura' => 'XSX'],
            ['nombre' => 'Nintendo Switch', 'abreviatura' => 'Switch'],
            ['nombre' => 'PlayStation 4', 'abreviatura' => 'PS4'],
            ['nombre' => 'Xbox One', 'abreviatura' => 'XONE'],
        ];

        foreach ($plataformas as $plataforma) {
            Plataforma::updateOrCreate(
                ['slug' => Str::slug($plataforma['nombre'])],
                [
                    'nombre' => $plataforma['nombre'],
                    'abreviatura' => $plataforma['abreviatura'],
                    'activo' => true,
                ]
            );
        }
    }
}
