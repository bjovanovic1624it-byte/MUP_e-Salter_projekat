<?php

namespace Database\Seeders;

use App\Models\DocumentType;
use App\Models\PoliceStation;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'dejan.zarkovic@example.com'],
            [
                'name' => 'Dejan Žarković',
                'jmbg' => '0101990710011',
                'phone' => '+381641234567',
                'role' => 'citizen',
                'locale' => 'sr',
                'password' => 'password123',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'ema.kovacs@example.com'],
            [
                'name' => 'Ema Kovaćs',
                'jmbg' => '1505992805012',
                'phone' => '+381631112233',
                'role' => 'citizen',
                'locale' => 'hu',
                'password' => 'password123',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'gavrilo.djordjevic@example.com'],
            [
                'name' => 'Gavrilo Đorđević',
                'jmbg' => '2003998710045',
                'phone' => '+381652223344',
                'role' => 'citizen',
                'locale' => 'sr',
                'password' => 'password123',
                'email_verified_at' => now(),
            ]
        );

        foreach (DocumentType::defaultDefinitions() as $definition) {
            $docType = DocumentType::updateOrCreate(
                ['name' => $definition['name']],
                [
                    'slug' => $definition['slug'],
                    'description' => $definition['description'],
                    'translations' => $definition['translations'],
                    'fee' => $definition['fee'],
                    'is_active' => $definition['is_active'],
                ]
            );

            DocumentType::seedRequiredDocumentsFor($docType);
        }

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
