<?php

namespace Database\Seeders;

use App\Models\School;
use Illuminate\Database\Seeder;

class SchoolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $schools = [
            [
                'nom_ecole' => 'École Primaire Al-Azhar',
                'api_url' => 'http://localhost:8001/api/invoices',
                'webhook_url' => 'http://localhost:8001/api/webhooks/payment',
                'api_key' => 'test_api_key_azhar_2025',
                'contact_email' => 'admin@azhar.mr',
                'contact_phone' => '+222 12 34 56 78',
                'is_active' => true,
            ],
            [
                'nom_ecole' => 'École Secondaire Ibn Khaldoun',
                'api_url' => 'http://localhost:8002/api/invoices',
                'webhook_url' => 'http://localhost:8002/api/webhooks/payment',
                'api_key' => 'test_api_key_khaldoun_2025',
                'contact_email' => 'contact@ibnkhaldoun.mr',
                'contact_phone' => '+222 98 76 54 32',
                'is_active' => true,
            ],
            [
                'nom_ecole' => 'Lycée Technique de Nouakchott',
                'api_url' => null,
                'webhook_url' => null,
                'api_key' => null,
                'contact_email' => 'info@lyceetechnique.mr',
                'contact_phone' => '+222 45 67 89 01',
                'is_active' => true,
            ],
        ];

        foreach ($schools as $school) {
            School::create($school);
        }
    }
}
