<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Guardian;
use App\Models\Subject;
use App\Models\Teacher;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ClassroomSeeder::class,
        ]);

        // Buat subjects dulu
        Subject::factory(12)->create();
        
        // Baru buat teachers (sudah ada subjects untuk subject_id)
        Teacher::factory(10)->create();
        
        // Guardian terakhir
        Guardian::factory(10)->create();
    }
}