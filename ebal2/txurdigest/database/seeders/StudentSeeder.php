<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{

    public function run(): void
    {
        Student::create([
            'name' => 'Jon Bilbao',
            'email' => 'jon@example.test',
            'birth_date' => '2006-03-15',
            'city' => 'Bilbo',
        ]);

        Student::create([
            'name' => 'Ane Etxeberria',
            'email' => 'ane@example.test',
            'birth_date' => '2005-11-08',
            'city' => 'Basauri',
        ]);
    }
}
