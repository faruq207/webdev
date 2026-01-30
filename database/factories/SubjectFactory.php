<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SubjectFactory extends Factory
{
    public function definition(): array
    {
        // Daftar mata pelajaran yang realistis
        $subjects = [
            ['name' => 'Matematika', 'code' => 'MTK'],
            ['name' => 'Bahasa Indonesia', 'code' => 'BIND'],
            ['name' => 'Bahasa Inggris', 'code' => 'BING'],
            ['name' => 'IPA', 'code' => 'IPA'],
            ['name' => 'IPS', 'code' => 'IPS'],
            ['name' => 'Pendidikan Agama', 'code' => 'PAI'],
            ['name' => 'PJOK', 'code' => 'PJOK'],
            ['name' => 'Seni Budaya', 'code' => 'SBD'],
            ['name' => 'Prakarya', 'code' => 'PKY'],
            ['name' => 'Fisika', 'code' => 'FIS'],
            ['name' => 'Kimia', 'code' => 'KIM'],
            ['name' => 'Biologi', 'code' => 'BIO'],
        ];

        static $index = 0;
        $subject = $subjects[$index % count($subjects)];
        $index++;

        return [
            'name' => $subject['name'],
            'code' => $subject['code'],
        ];
    }
}