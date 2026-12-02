<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'alamat' => 'HKBP Mahanaim Batam',
            'jadwal_ibadah' => '[HARI, JAM]',
            'instagram' => '@ekklesia.nhkbpmahanaimbatam',
            'whatsapp' => '+62 823-6990-8303',
            'tagline' => 'PELAYANAN, PERSEKUTUAN, DAN KREATIVITAS ANAK MUDA HKBP MAHANAIM',
        ];

        foreach ($settings as $key => $value) {
            Setting::create(compact('key', 'value'));
        }
    }
}
