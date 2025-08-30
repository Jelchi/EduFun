<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Writer;
use App\Models\Category;

class writerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $interactiveMultimedia = Category::where('name', 'Interactive Multimedia')->first();
        $softwareEngineering = Category::where('name', 'Software Engineering')->first();

        Writer::create([
            'name' => 'Bia Mecca Annisa',
            'profile' => 'assets/img/1.jpeg',
            'category_id' => $interactiveMultimedia->id,
        ]);

        Writer::create([
            'name' => 'Jelvis Anggono',
            'profile' => 'assets/img/2.jpg',
            'category_id' => $softwareEngineering->id,
        ]);

        Writer::create([
            'name' => 'Jelena Anggono',
            'profile' => 'assets/img/3.jpg',
            'category_id' => $softwareEngineering->id,
        ]);
    }
}
