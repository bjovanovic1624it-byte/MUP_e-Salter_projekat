<?php

namespace Database\Seeders;

use App\Models\PoliceStation;
use Illuminate\Database\Seeder;

class PoliceStationSeeder extends Seeder
{
    public function run(): void
    {
        foreach (PoliceStation::defaultDefinitions() as $station) {
            PoliceStation::updateOrCreate(
                ['name' => $station['name']],
                [
                    'address' => $station['address'],
                    'city' => $station['city'],
                    'is_active' => $station['is_active'],
                ]
            );
        }
    }
}
