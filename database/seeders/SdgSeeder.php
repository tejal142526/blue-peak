<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SdgSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sdgs = [
            [
                'sdg_name' => 'No Poverty',
                'image' => "no_poverty.svg",
            ],
            [
                'sdg_name' => 'Zero Hunger',
                'image' => "zero_hunger.svg",
            ],
            [
                'sdg_name' => 'Good health and well-being',
                'image' => "good_health.svg",
            ],
            [
                'sdg_name' => 'Quality Education',
                'image' => "quality_education.svg",
            ],
            [
                'sdg_name' => 'Gender Equality',
                'image' => "gender_equality.svg",
            ],
            [
                'sdg_name' => 'Clean Water and sanitation',
                'image' => "clean_water.svg",
            ],
            [
                'sdg_name' => 'Affordable and clean energy',
                'image' => "clean_energy.svg",
            ],
            [
                'sdg_name' => 'Decent work and economic growth',
                'image' => "decent_work.svg",
            ],
            [
                'sdg_name' => 'Industry, innovation and infrastructure',
                'image' => "industry.svg",
            ],
            [
                'sdg_name' => 'Reduced Inequalities',
                'image' => "reduce_inequality.svg",
            ],
            [
                'sdg_name' => 'Sustainable Cities and communities',
                'image' => "sustainable_cities.svg",
            ],
            [
                'sdg_name' => 'Responsible consumption and production',
                'image' => "responsible.svg",
            ],
            [
                'sdg_name' => 'Climate action',
                'image' => "climate_action.svg",
            ],
            [
                'sdg_name' => 'Life below water',
                'image' => "life_below_water.svg",
            ],
            [
                'sdg_name' => 'Life on land',
                'image' => "life_on_land.svg",
            ],
            [
                'sdg_name' => 'Peace, justice and strong institutions',
                'image' => "peace.svg",
            ],
            [
                'sdg_name' => 'Partnerships for the goals',
                'image' => "partnership.svg",
            ],
        ];

        foreach ($sdgs as $sdg) {
            DB::table('sdg')->updateOrInsert(
                ['sdg_name' => $sdg['sdg_name']],
                ['image' => $sdg['image']]
            );
        }
        
    }
}
