<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Procesadores',
            'Placas Madre',
            'Tarjetas Gráficas',
            'Memoria RAM',
            'Almacenamiento',
            'Fuentes de Poder',
            'Gabinetes',
            'Refrigeración',
        ];

        foreach ($categories as $name) {
            Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }
    }
}
