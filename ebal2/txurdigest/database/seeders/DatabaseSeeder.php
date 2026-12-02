<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // $this->call(StudentSeeder::class);

        // if (Student::count() < 20) {
        //     Student::factory()->count(20 - Student::count())->create();
        // }

        // if (Teacher::count() < 5) {
        //     Teacher::factory()->count(5 - Teacher::count())->create();
        // }

        $this->call(ModuleSeeder::class);

    }
}
