<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Device;
use App\Models\SoilMeasurement;

class DeviceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $devices = [
            [
                'name' => 'Sensor Tanah Jakarta',
                'latitude' => -6.2088,
                'longitude' => 106.8456,
                'status' => 'active'
            ],
            [
                'name' => 'Sensor Tanah Bandung',
                'latitude' => -6.9147,
                'longitude' => 107.6098,
                'status' => 'active'
            ],
            [
                'name' => 'Sensor Tanah Surabaya',
                'latitude' => -7.2504,
                'longitude' => 112.7688,
                'status' => 'active'
            ]
        ];

        foreach ($devices as $d) {
            $device = Device::create($d);
            
            SoilMeasurement::create([
                'device_id' => $device->id,
                'ph_level' => rand(50, 75) / 10, // 5.0 to 7.5
                'moisture' => rand(40, 80),
                'temperature' => rand(25, 32),
                'nitrogen' => rand(10, 50),
                'phosphorus' => rand(10, 50),
                'potassium' => rand(10, 50),
            ]);
        }
    }
}
