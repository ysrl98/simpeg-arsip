<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RefGolongan;
use App\Models\RefJabatan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Gunakan Faker lokasi Indonesia agar nama & alamatnya nyata
        $faker = Faker::create('id_ID');

        // Pastikan ada data Master dulu agar tidak error
        if (RefGolongan::count() == 0 || RefJabatan::count() == 0) {
            $this->command->info('Harap jalankan MasterDataSeeder terlebih dahulu!');
            return;
        }

        // Loop untuk membuat 10 user
        // for ($i = 1; $i <= 10; $i++) {
            
            // Ambil ID Golongan & Jabatan secara acak dari database
            $randomGolongan = RefGolongan::inRandomOrder()->first();
            $randomJabatan = RefJabatan::inRandomOrder()->first();

            // Generate NIP acak (format 18 digit)
            // Format: YYYYMMDD YYYYMM J XXX (TahunLahir BulanLahirTglLahir TahunMasukBulanMasuk JK Urut)
            $nip = $faker->numerify('19##########') . $faker->numerify('########'); 

            User::create([
                'nip'            => substr($nip, 0, 18), // Pastikan 18 digit
                'name'           => $faker->name,
                'nik'            => $faker->nik(), // Faker Indonesia punya generator NIK
                'alamat'         => $faker->address,
                'golongan_id'    => $randomGolongan->id,
                'jabatan_id'     => $randomJabatan->id,
                'password'       => Hash::make('password'), // Semua password: password
                'role'           => 'admin',
                'status_pegawai' => 'aktif',
            ]);
        // }
    }
}