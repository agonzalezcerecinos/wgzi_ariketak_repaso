<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Student;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $jon = Student::where('email', 'jon@example.test')->firstOrFail();
        $ane = Student::where('email', 'ane@example.test')->firstOrFail();
        $dws = Module::where('code', 'WGZI')->firstOrFail();
        $dwc = Module::where('code', 'WGBI')->firstOrFail();

        $dws->students()->syncWithoutDetaching([
            $jon->id => ['grade' => mt_rand(0,10)],
            $ane->id => ['grade' => mt_rand(0,10)]
        ]);

        $dwc->students()->syncWithoutDetaching([
            $jon->id => ['grade' => mt_rand(0, 10)]
        ]);

        $dws->students()->attach([$jon->id, $ane->id]);
        $dwc->students()->attach([$jon->id]);
    }
}
