<?php

namespace Database\Seeders;

use App\Models\ApplicationRequest;
use App\Models\Appointment;
use App\Models\DocumentType;
use App\Models\Payment;
use App\Models\PoliceStation;
use App\Models\User;
use Illuminate\Database\Seeder;

class ApplicationRequestSeeder extends Seeder
{
    public function run(): void
    {
        $dejan = User::where('email', 'dejan.zarkovic@example.com')->first();
        $ema = User::where('email', 'ema.kovacs@example.com')->first();
        $gavrilo = User::where('email', 'gavrilo.djordjevic@example.com')->first();

        $passport = DocumentType::where('slug', 'pasos')->first();
        $idCard = DocumentType::where('slug', 'licna-karta')->first();
        $driverLicense = DocumentType::where('slug', 'vozacka-dozvola')->first();
        $station = PoliceStation::first();

        if ($dejan && $passport) {
            $dejanRequest = ApplicationRequest::updateOrCreate(
                ['request_number' => 'MUP-2026-DEMO01'],
                [
                    'user_id' => $dejan->id,
                    'document_type_id' => $passport->id,
                    'identity_method' => 'password_otp',
                    'locale' => 'sr',
                    'status' => 'paid',
                    'applicant_data' => [
                        'full_name' => 'Dejan Žarković',
                        'jmbg' => '0101990710011',
                    ],
                    'fee_amount' => $passport->fee,
                    'submitted_at' => now()->subDays(2),
                    'physical_visit_required' => false,
                ]
            );

            if ($station) {
                Appointment::updateOrCreate(
                    ['application_request_id' => $dejanRequest->id],
                    [
                        'police_station_id' => $station->id,
                        'appointment_at' => now()->addDays(3)->setTime(10, 0),
                        'status' => 'booked',
                    ]
                );
            }

            Payment::updateOrCreate(
                ['application_request_id' => $dejanRequest->id],
                [
                    'reference_number' => '97-261228-DEMO1',
                    'amount' => $passport->fee,
                    'method' => 'card',
                    'status' => 'paid',
                    'provider_reference' => 'PAY-DEMO0001',
                    'paid_at' => now()->subDays(2),
                ]
            );
        }

        if ($ema && $idCard) {
            ApplicationRequest::updateOrCreate(
                ['request_number' => 'MUP-2026-DEMO02'],
                [
                    'user_id' => $ema->id,
                    'document_type_id' => $idCard->id,
                    'identity_method' => 'password_otp',
                    'locale' => 'hu',
                    'status' => 'submitted',
                    'applicant_data' => [
                        'full_name' => 'Ema Kovács',
                        'last_name' => 'Kovács',
                        'jmbg' => '1505992805012',
                    ],
                    'fee_amount' => $idCard->fee,
                    'submitted_at' => now()->subDay(),
                    'physical_visit_required' => false,
                ]
            );
        }

        if ($gavrilo && $driverLicense) {
            ApplicationRequest::updateOrCreate(
                ['request_number' => 'MUP-2026-DEMO03'],
                [
                    'user_id' => $gavrilo->id,
                    'document_type_id' => $driverLicense->id,
                    'identity_method' => 'certificate',
                    'locale' => 'sr',
                    'status' => 'draft',
                    'applicant_data' => [
                        'full_name' => 'Gavrilo Đorđević',
                        'jmbg' => '2003998710045',
                    ],
                    'fee_amount' => $driverLicense->fee,
                    'submitted_at' => null,
                    'physical_visit_required' => true,
                ]
            );
        }
    }
}
