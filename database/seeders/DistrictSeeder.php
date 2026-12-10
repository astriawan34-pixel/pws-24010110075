<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            '96.71' => [
                ['96.71.01', 'Sorong Barat'],
                ['96.71.02', 'Sorong Timur'],
            ],
            '96.01' => [
                ['96.01.01', 'Aimas'],
                ['96.01.02', 'Mariat'],
            ],
            '96.02' => [
                ['96.02.01', 'Teminabuan'],
                ['96.02.02', 'Inanwatan'],
            ],
            '96.03' => [
                ['96.03.01', 'Waigeo Selatan'],
                ['96.03.02', 'Misool'],
            ],
        ];

        foreach ($data as $cityCode => $districts) {
            $city = City::where('code', $cityCode)->firstOrFail();

            foreach ($districts as [$code, $name]) {
                District::create(['city_id' => $city->id, 'code' => $code, 'name' => $name]);
            }
        }
    }
}