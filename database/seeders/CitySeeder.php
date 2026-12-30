<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $province = Province::where('code', 'KALTIM')->firstOrFail();

        City::create(['province_id' => $province->id, 'code' => '64.71', 'name' => 'Kota Samarinda']);
        City::create(['province_id' => $province->id, 'code' => '64.72', 'name' => 'Kota Balikpapan']);
        City::create(['province_id' => $province->id, 'code' => '64.01', 'name' => 'Kabupaten Paser']);
        City::create(['province_id' => $province->id, 'code' => '64.02', 'name' => 'Kabupaten Kutai Kartanegara']);
    }
}