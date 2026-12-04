<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Sdm;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $sdm = Sdm::where('nip', '199001012020011001')->firstOrFail();

        $user = User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'sdm_id' => $sdm->id,
                'password' => 'password123',
            ]
        );

        $user->assignRole([
            'sivitas',
            'pme',
            'verifikator',
            'kapus',
        ]);
    }
}