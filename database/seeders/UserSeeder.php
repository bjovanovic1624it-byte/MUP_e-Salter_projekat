<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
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

        User::updateOrCreate(
            ['email' => 'admin@mup.gov.rs'],
            [
                'name' => 'MUP Administrator',
                'jmbg' => '0000000000001',
                'phone' => '+381113062000',
                'role' => 'admin',
                'locale' => 'sr',
                'password' => 'admin12345',
                'email_verified_at' => now(),
            ]
        );
    }
}
