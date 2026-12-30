<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $city = City::where('code', '64.71')->firstOrFail(); // Kota Samarinda

        District::create(['city_id' => $city->id, 'code' => '64.71.01', 'name' => 'Samarinda Ilir']);
        District::create(['city_id' => $city->id, 'code' => '64.71.02', 'name' => 'Samarinda Kota']);
        District::create(['city_id' => $city->id, 'code' => '64.71.03', 'name' => 'Samarinda Seberang']);
    }
}