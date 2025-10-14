<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Genre;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        Genre::create([
            'name' => 'Romance',
            'desciption' => 'Genre yang menekankan pada hubungan romantis dan cinta.'
        ]);

        Genre::create([
            'name' => 'Fantasi',
            'desciption' => 'Genre yang mengeksplorasi imajinasi dan dunia tak nyata.'
        ]);
    }
}
