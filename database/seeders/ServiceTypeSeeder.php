<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ServiceType;

class ServiceTypeSeeder extends Seeder
{
    public function run(): void
    {
        $serviceTypes = [
            ['name' => 'Installation', 'description' => 'Installation services', 'estimated_duration' => 2.0],
            ['name' => 'Maintenance', 'description' => 'Regular maintenance services', 'estimated_duration' => 1.5],
            ['name' => 'Repair', 'description' => 'Repair and troubleshooting', 'estimated_duration' => 3.0],
            ['name' => 'Consultation', 'description' => 'Consultation and assessment', 'estimated_duration' => 1.0],
            ['name' => 'Emergency', 'description' => 'Emergency services', 'estimated_duration' => 4.0],
        ];

        foreach ($serviceTypes as $type) {
            ServiceType::create($type);
        }
    }
}
