<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Status;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            ['name' => 'New', 'description' => 'New service request', 'color' => '#6B7280'],
            ['name' => 'In Progress', 'description' => 'Service is being worked on', 'color' => '#3B82F6'],
            ['name' => 'Completed', 'description' => 'Service has been completed', 'color' => '#10B981'],
            ['name' => 'Cancelled', 'description' => 'Service was cancelled', 'color' => '#EF4444'],
        ];

        foreach ($statuses as $status) {
            Status::create($status);
        }
    }
}
