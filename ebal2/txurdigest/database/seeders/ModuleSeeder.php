<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Module;
use Illuminate\Database\Seeder;

class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Module::create([
            'name' => 'Adimen artifizial profesionala',
            'code' => 'HM3',
            'teacher_id' => '1',
        ]);

        Module::create([
            'name' => 'Web-aplikazioen hedapena',
            'code' => 'WAH',
            'teacher_id' => '1',
        ]);

        Module::create([
            'name' => 'Web interfazeen diseinua',
            'code' => 'WID',
            'teacher_id' => '2',
        ]);
        Module::create([
            'name' => 'Web diseinu eraginkorra: SEOa, erabilgarritasuna eta irisgarritasuna',
            'code' => 'HM2',
            'teacher_id' => '2',
        ]);

        Module::create([
            'name' => 'Informatika sistemak',
            'code' => 'SINF',
            'teacher_id' => '2',
        ]);

        Module::create([
            'name' => 'Enplegagarritasunerako ibilbide pertsonala II',
            'code' => 'IPE',
            'teacher_id' => '3',
        ]);

        Module::create([
            'name' => 'Zerbitzari-inguruneko web-garapena',
            'code' => 'WGZI',
            'teacher_id' => '4',
        ]);

        Module::create([
            'name' => 'Zerbitzari-inguruneko web-garapena',
            'code' => 'WGZI',
            'teacher_id' => '4',
        ]);

        Module::create([
            'name' => 'Bezero-inguruneko web-garapena',
            'code' => 'WGBI',
            'teacher_id' => '5',
        ]);
    }
}

