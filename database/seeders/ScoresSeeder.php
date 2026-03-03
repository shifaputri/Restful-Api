<?php

namespace Database\Seeders;

use App\Models\scores;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ScoresSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        scores::create([
            'name' => 'Math Quiz',
            'value' => 95,
            'student' => 'Ahmad',
        ]);

        scores::create([
            'name' => 'English Test',
            'value' => 87,
            'student' => 'Siti',
        ]);

        scores::create([
            'name' => 'Science Exam',
            'value' => 92,
            'student' => 'Budi',
        ]);

        scores::create([
            'name' => 'History Quiz',
            'value' => 78,
            'student' => 'Ani',
        ]);

        scores::create([
            'name' => 'PE Test',
            'value' => 88,
            'student' => 'Rudi',
        ]);
    }
}
