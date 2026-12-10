<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'PBD')->firstOrFail();

        City::create(['province_id' => $province->id, 'code' => '96.71', 'name' => 'Kota Sorong']);
        City::create(['province_id' => $province->id, 'code' => '96.01', 'name' => 'Kabupaten Sorong']);
        City::create(['province_id' => $province->id, 'code' => '96.02', 'name' => 'Kabupaten Sorong Selatan']);
        City::create(['province_id' => $province->id, 'code' => '96.03', 'name' => 'Kabupaten Raja Ampat']);
    }
} 