<?php

namespace Database\Seeders;

use App\Models\Province;
use Illuminate\Database\Seeder;

class ProvinceSeeder extends Seeder
{
    public function run(): void
    {
        Province::create([
            'code' => 'KALTIM',
            'name' => 'Kalimantan Timur'
        ]);
    }
}