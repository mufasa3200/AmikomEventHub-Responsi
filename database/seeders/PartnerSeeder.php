<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Partner;

class PartnerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run() {
        $faker = \Faker\Factory::create();
        foreach(range(1, 5) as $index) {
            Partner::create([
                'name' => $faker->company,
                'logo_url' => 'https://placehold.co/200x200'
            ]);
        }
    }
}    
