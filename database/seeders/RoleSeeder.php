<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Sivitas',
                'slug' => 'sivitas',
                'description' => 'Pengguna yang menginput dan mengelola laporan riset.',
            ],
            [
                'name' => 'PME',
                'slug' => 'pme',
                'description' => 'Pengelola pemantauan dan evaluasi.',
            ],
            [
                'name' => 'Verifikator',
                'slug' => 'verifikator',
                'description' => 'Pengguna yang melakukan verifikasi laporan.',
            ],
            [
                'name' => 'Kapus',
                'slug' => 'kapus',
                'description' => 'Pimpinan yang memantau rekapitulasi laporan.',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['slug' => $role['slug']],
                $role
            );
        }
    }
}
