<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seeder untuk admin
        $this->call(AdminUserSeeder::class);

        // Seeder untuk user biasa
        $this->call(UserSeeder::class);

        // Jika nanti ingin menambahkan data dokter, layanan, appointment,
        // tinggal panggil seeder tambahan di sini, misal:
        // $this->call(DoctorSeeder::class);
        // $this->call(ServiceSeeder::class);
        // $this->call(AppointmentSeeder::class);
    }
}
