<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\ShulRow::query()->updateOrCreate(
            ['shul_name' => 'Shul 1'],
            [
                'shul_name' => 'Shul 1',
                'rabbi_name' => 'Rabbi 1',
                'nusach' => 'ashkenaz',
                'phone_no' => 'Phone 1',
                'city_name' => 'City 1',
                'member' => true,
                'updated_on' => '2026-12-02',
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\ShulRow::query()->updateOrCreate(
            ['shul_name' => 'Shul 2'],
            [
                'shul_name' => 'Shul 2',
                'rabbi_name' => 'Rabbi 2',
                'nusach' => 'sefard',
                'phone_no' => 'Phone 2',
                'city_name' => 'City 2',
                'member' => false,
                'updated_on' => '2026-12-03',
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\ShulRow::query()->updateOrCreate(
            ['shul_name' => 'Shul 3'],
            [
                'shul_name' => 'Shul 3',
                'rabbi_name' => 'Rabbi 3',
                'nusach' => 'edot',
                'phone_no' => 'Phone 3',
                'city_name' => 'City 3',
                'member' => true,
                'updated_on' => '2026-12-04',
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Shulroll Shul',
                'reach' => 'desk1@synagogue-directory.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'rabbi',
                'place_name' => 'Shulroll Shul',
                'reach' => 'desk2@synagogue-directory.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'gabbai',
                'place_name' => 'Shulroll Shul',
                'reach' => 'desk3@synagogue-directory.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
    }
}
