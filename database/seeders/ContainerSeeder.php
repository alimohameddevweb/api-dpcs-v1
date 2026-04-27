<?php

namespace Database\Seeders;

use App\Models\Container;
use App\Models\ContainerActivity;
use Illuminate\Database\Seeder;

class ContainerSeeder extends Seeder
{
    public function run(): void
    {
        $container = Container::create([
            'container_no' => 'LMCU9209608',
            'manifest_no'  => 'MSTRNO13223',
            'vessel_name'  => 'JOLLY ARGENTO',
            'berth'        => 'BA20260317',
            'size'         => "20'",
            'type'         => 'DRY',
            'weight'       => 18500,
            'arrival_date' => '2026-03-17',
            'status'       => 'DISCHARGED',
        ]);

        $activities = [
            ['title' => 'Import Status',       'status' => 'ACCEPTED',        'activity_date' => '2026-03-17 08:30:00'],
            ['title' => 'Container Discharge',  'status' => 'DISCHARGED',      'activity_date' => '2026-03-18 14:15:00'],
            ['title' => 'Electronic Delivery',  'status' => 'Pending Payment', 'activity_date' => '2026-03-19 09:00:00'],
            ['title' => 'Port Fees Invoice',    'status' => 'Amendment',       'activity_date' => '2026-03-20 11:45:00'],
            ['title' => 'Transport Order',      'status' => 'ACCEPTED',        'activity_date' => '2026-03-21 16:00:00'],
        ];

        foreach ($activities as $act) {
            ContainerActivity::create([
                'container_id' => $container->id,
                ...$act,
            ]);
        }
    }
}
