<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'SULSEL')->firstOrFail();

        $cities = [
            ['code' => '73.06', 'name' => 'Kabupaten Gowa'],
            ['code' => '73.71', 'name' => 'Kota Makassar'],
            ['code' => '73.72', 'name' => 'Kota Parepare'],
            ['code' => '73.73', 'name' => 'Kota Palopo'],
        ];

        foreach ($cities as $city) {
            City::updateOrCreate(
                ['code' => $city['code']],
                [
                    'province_id' => $province->id,
                    'name' => $city['name'],
                ]
            );
        }
    }
}
