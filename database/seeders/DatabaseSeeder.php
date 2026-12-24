<?php

namespace Database\Seeders;

use App\Models\Rumah;
use App\Models\User;
use App\Services\KreditService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(['username' => 'admin'], [
            'name' => 'Admin Jimpitan', 'email' => 'admin@jimpitan.test',
            'password' => Hash::make('password'), 'role' => 'admin',
        ]);

        // Akun yang dipakai terus di gadget bersama ronda (hanya bisa scan).
        User::updateOrCreate(['username' => 'ronda'], [
            'name' => 'Gadget Ronda', 'email' => 'ronda@jimpitan.test',
            'password' => Hash::make('ronda1234'), 'role' => 'petugas',
        ]);

        if (Rumah::count() === 0) {
            $kredit = app(KreditService::class);

            foreach ([[1, 1, 'Pak Budi'], [1, 2, 'Bu Siti'], [1, 3, 'Pak Joko'], [2, 1, 'Bu Rina'], [2, 2, 'Pak Dimas']] as [$rt, $urut, $nama]) {
                [$rumah] = Rumah::daftarkan(['rt' => $rt, 'urut' => $urut, 'nama' => $nama], '123456'); // PIN contoh
                if ($urut === 1) {
                    $kredit->topupTunai($rumah, 10, $admin);
                }
            }
        }
    }
}
