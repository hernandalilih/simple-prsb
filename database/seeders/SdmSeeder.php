<?php

namespace Database\Seeders;

use App\Models\Sdm;
use Illuminate\Database\Seeder;

class SdmSeeder extends Seeder
{
    public function run(): void
    {
        Sdm::updateOrCreate(
            ['nip' => '199001012020011001'],
            [
                'nama_pegawai' => 'Test User',
                'email' => 'test@example.com',
                'sivitas' => 'Dosen',
                'status_pegawai' => 'Aktif',
            ]
        );
    }
}
