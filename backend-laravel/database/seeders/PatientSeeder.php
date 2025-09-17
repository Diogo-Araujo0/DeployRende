<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Patient;
use Illuminate\Support\Facades\DB;

class PatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $patients = [
            [
                'name' => 'Samuel Thompson',
                'avatar_id' => 'man-30',
                'gender' => 'male',
                'age' => 45,
                'description' => 'A married man with anxiety problems, works as an accountant and is worried about his health.',
                'enabled' => true,
            ],
            [
                'name' => 'Jane Smith',
                'avatar_id' => 'patient_002',
                'gender' => 'female',
                'age' => 32,
                'description' => 'A single woman who is a fitness enthusiast and recently started a new job in marketing.',
                'enabled' => true,
            ],
            [
                'name' => 'Peter Jones',
                'avatar_id' => 'patient_003',
                'gender' => 'male',
                'age' => 28,
                'description' => 'An unemployed guy with an active social life, enjoys playing football and going out with friends.',
                'enabled' => true,
            ],
            [
                'name' => 'Anne Taylor',
                'avatar_id' => 'patient_004',
                'gender' => 'female',
                'age' => 55,
                'description' => 'A retired teacher, married, who loves gardening and spends time with her grandchildren.',
                'enabled' => true,
            ],
            [
                'name' => 'Carl Davis',
                'avatar_id' => 'patient_005',
                'gender' => 'male',
                'age' => 38,
                'description' => 'A divorced man, works as a delivery driver, recently started running to improve his health.',
                'enabled' => true,
            ],
        ];

        foreach ($patients as $patient) {
            $base = Patient::create([
                'name' => $patient['name'],
                'avatar_id' => $patient['avatar_id'],
                'gender' => $patient['gender'],
                'age' => $patient['age'],
                'enabled' => $patient['enabled'],
            ]);

            DB::table('patient_translations')->insert([
                'patient_id' => $base->id,
                'locale' => 'en',
                'description' => $patient['description'],
            ]);

            // Add extra locales for the first record only (avatar_id = man-30)
            if ($patient['avatar_id'] === 'man-30') {
                DB::table('patient_translations')->insert([
                    'patient_id' => $base->id,
                    'locale' => 'pt',
                    'description' => 'Homem casado com problemas de ansiedade, trabalha como contabilista e está preocupado com a sua saúde.',
                ]);
                DB::table('patient_translations')->insert([
                    'patient_id' => $base->id,
                    'locale' => 'tr',
                    'description' => 'Evli bir erkek, muhasebeci olarak çalışıyor ve sağlığı konusunda endişeli; anksiyete sorunları yaşıyor.',
                ]);
                DB::table('patient_translations')->insert([
                    'patient_id' => $base->id,
                    'locale' => 'da',
                    'description' => 'Gift mand med angstproblemer, arbejder som revisor og er bekymret for sit helbred.',
                ]);
            }
        }
    }
}
