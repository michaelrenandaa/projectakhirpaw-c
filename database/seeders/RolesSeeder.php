<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'pemilik_kos',
            'penghuni'
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['nama_role' => $role],
                [
                    'updated_at' => now(),
                    'created_at' => now()
                ]
            );
        }
    }
}
