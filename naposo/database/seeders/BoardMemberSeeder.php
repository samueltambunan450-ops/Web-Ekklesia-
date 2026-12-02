<?php

namespace Database\Seeders;

use App\Models\BoardMember;
use Illuminate\Database\Seeder;

class BoardMemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            ['name' => '[NAMA KETUA]', 'position' => 'Ketua', 'sort_order' => 1],
            ['name' => '[NAMA WAKIL]', 'position' => 'Wakil Ketua', 'sort_order' => 2],
            ['name' => '[NAMA SEKRETARIS]', 'position' => 'Sekretaris', 'sort_order' => 3],
            ['name' => '[NAMA BENDAHARA]', 'position' => 'Bendahara', 'sort_order' => 4],
        ];

        foreach ($members as $member) {
            BoardMember::create(array_merge($member, ['period' => '2026-2028']));
        }
    }
}
