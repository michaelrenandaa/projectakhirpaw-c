<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PemilikKosSeeder extends Seeder
{
    public function run(): void
    {
        $role = Role::where('nama_role', 'pemilik_kos')
            ->firstOrFail();

        User::firstOrCreate(
            [
                'email' => 'pemilik@gmail.com',
            ],
            [
                'name' => 'Pemilik Kost',
                'password' => Hash::make('Pemilik123!'),
                'id_role' => $role->id_role,
                'no_telepon' => null,
                'alamat' => null,
            ]
        );
    }
}
