<?php

namespace Database\Seeders;

use App\Models\Province;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProvinceSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Province::create([
            'code' => 'KALTIM',
            'name' => 'Kalimantan Timur'
        ]);
    }
}