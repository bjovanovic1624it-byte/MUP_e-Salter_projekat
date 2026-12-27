<?php

namespace Database\Factories;

use App\Models\ApplicationRequest;
use App\Models\PoliceStation;
use Illuminate\Database\Eloquent\Factories\Factory;

class AppointmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'application_request_id' => ApplicationRequest::factory(),
            'police_station_id' => PoliceStation::factory(),
            'appointment_at' => now()->addDays(2)->setTime(9, 0),
            'status' => 'booked',
        ];
    }
}
