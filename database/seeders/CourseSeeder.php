<?php

namespace Database\Seeders;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Category;
use App\Models\Writer;

class courseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        //
        $interactiveMultimedia = Category::where('name', 'Interactive Multimedia')->first();
        $softwareEngineering = Category::where('name', 'Software Engineering')->first();

        $bia = Writer::where('name', 'Bia Mecca Annisa')->first();
        $jelvis = Writer::where('name', 'Jelvis Anggono')->first();
        $jelena = Writer::where('name', 'Jelena Anggono')->first();

        Course::create([
            'name' => 'Human Interactive Design',
            'desc' => 'HCI nih bossque',
            'banner' => 'assets/img/2.jpg',
            'date' => '2023-12-4',
            'article' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ex explicabo iusto repellat repellendus omnis nam a cum, temporibus, dolorum tenetur eum distinctio fuga veritatis harum libero quis blanditiis voluptatem? Modi?',
            'writer_id' => $bia->id,
            'category_id' => $interactiveMultimedia->id,
        ]);

        Course::create([
            'name' => 'User Experience',
            'desc' => 'UX nih bosswque',
            'banner' => 'assets/img/1.jpeg',
            'date' => '2023-12-4',
            'article' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ex explicabo iusto repellat repellendus omnis nam a cum, temporibus, dolorum tenetur eum distinctio fuga veritatis harum libero quis blanditiis voluptatem? Modi?',
            'writer_id' => $jelvis->id,
            'category_id' => $interactiveMultimedia->id,
        ]);

        Course::create([
            'name' => 'User Experience for Digital Business',
            'desc' => 'UX upgrade nih bossque',
            'banner' => 'assets/img/2.jpg',
            'date' => '2023-12-4',
            'article' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ex explicabo iusto repellat repellendus omnis nam a cum, temporibus, dolorum tenetur eum distinctio fuga veritatis harum libero quis blanditiis voluptatem? Modi?',
            'writer_id' => $bia->id,
            'category_id' => $interactiveMultimedia->id,
        ]);

        Course::create([
            'name' => 'Pattern',
            'desc' => 'HCI nih bossque',
            'banner' => 'assets/img/2.jpg',
            'date' => '2023-12-4',
            'article' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ex explicabo iusto repellat repellendus omnis nam a cum, temporibus, dolorum tenetur eum distinctio fuga veritatis harum libero quis blanditiis voluptatem? Modi?',
            'writer_id' => $jelena->id,
            'category_id' => $softwareEngineering->id,
        ]);

        Course::create([
            'name' => 'Agile SE',
            'desc' => 'HCI nih bossque',
            'banner' => 'assets/img/2.jpg',
            'date' => '2023-12-4',
            'article' => '	Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ex explicabo iusto repellat repellendus omnis nam a cum, temporibus, dolorum tenetur eum distinctio fuga veritatis harum libero quis blanditiis voluptatem? Modi?',
            'writer_id' => $jelena->id,
            'category_id' => $softwareEngineering->id,
        ]);

        Course::create([
            'name' => 'Code XP Programming',
            'desc' => 'SE nih bossque',
            'banner' => 'assets/img/2.jpg',
            'date' => '2023-12-4',
            'article' => '	Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ex explicabo iusto repellat repellendus omnis nam a cum, temporibus, dolorum tenetur eum distinctio fuga veritatis harum libero quis blanditiis voluptatem? Modi?',
            'writer_id' => $jelvis->id,
            'category_id' => $softwareEngineering->id,
        ]);
    }
}
