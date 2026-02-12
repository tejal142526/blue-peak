<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('countries')->insert([
            [
                'country_name' => 'Namibia',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'country_name' => 'Zimbabwe',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'country_name' => 'Botswana',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Eswatini',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Lesotho',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'South Africa',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Angola',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Zambia',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Rwanda',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Somalia',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Morocco',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Tunisia',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Algeria',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Libya',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Senegal',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Guinea-Bissau',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Central African Republic',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Nigeria',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Benin',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Togo',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Cameroon',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Ivory Coast',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Ghana',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Guinea',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Liberia',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Sierra Leone',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Western Sahara',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Mauritania',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Mali',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Burkina Faso',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Niger',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Chad',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Egypt',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Gabon',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Equatorial Guinea',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Congo',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Sudan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Djibouti',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Eritrea',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Ethiopia',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Kenya',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Uganda',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Madagascar',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],[
                'country_name' => 'The Democratic Republic of Congo',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],[
                'country_name' => 'Burundi',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],[
                'country_name' => 'Mozambique',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],[
                'country_name' => 'Tanzania',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ], [
                'country_name' => 'Malawi',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
