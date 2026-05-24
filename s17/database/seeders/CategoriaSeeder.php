<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            ['nombre' => 'Novela',          'descripcion' => 'Obras de ficción narrativa extensa.'],
            ['nombre' => 'Ciencia Ficción',  'descripcion' => 'Literatura especulativa basada en ciencia y tecnología.'],
            ['nombre' => 'Fantasía',         'descripcion' => 'Mundos imaginarios con elementos mágicos.'],
            ['nombre' => 'Historia',         'descripcion' => 'Relatos y análisis de eventos históricos.'],
            ['nombre' => 'Tecnología',       'descripcion' => 'Libros sobre informática, IA y desarrollo.'],
            ['nombre' => 'Autoayuda',        'descripcion' => 'Guías para el desarrollo personal.'],
            ['nombre' => 'Poesía',           'descripcion' => 'Expresión literaria en verso.'],
            ['nombre' => 'Terror',           'descripcion' => 'Narrativa diseñada para generar miedo o suspenso.'],
        ];

        foreach ($categorias as $cat) {
            Categoria::firstOrCreate(['nombre' => $cat['nombre']], $cat);
        }
    }
}
