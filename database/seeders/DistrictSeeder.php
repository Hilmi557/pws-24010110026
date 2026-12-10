<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $districts = [
            // Kabupaten Gowa
            ['city_code' => '73.06', 'code' => '73.06.01', 'name' => 'Bontonompo'],
            ['city_code' => '73.06', 'code' => '73.06.02', 'name' => 'Bajeng'],

            // Kota Makassar
            ['city_code' => '73.71', 'code' => '73.71.01', 'name' => 'Mariso'],
            ['city_code' => '73.71', 'code' => '73.71.02', 'name' => 'Mamajang'],

            // Kota Parepare
            ['city_code' => '73.72', 'code' => '73.72.01', 'name' => 'Bacukiki'],
            ['city_code' => '73.72', 'code' => '73.72.02', 'name' => 'Ujung'],

            // Kota Palopo
            ['city_code' => '73.73', 'code' => '73.73.01', 'name' => 'Wara'],
            ['city_code' => '73.73', 'code' => '73.73.02', 'name' => 'Wara Utara'],
        ];

        foreach ($districts as $district) {
            $city = City::where('code', $district['city_code'])->firstOrFail();

            District::updateOrCreate(
                ['code' => $district['code']],
                [
                    'city_id' => $city->id,
                    'name' => $district['name'],
                ]
            );
        }
    }
}
