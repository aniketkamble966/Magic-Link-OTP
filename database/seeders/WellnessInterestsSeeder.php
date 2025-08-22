<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WellnessInterestsSeeder extends Seeder
{
    public function run(): void
    {
        $items = ['Yoga','Meditation','Fitness','Nutrition','Sleep','Breathwork'];
        foreach ($items as $name) {
            DB::table('wellness_interests')->updateOrInsert(['name' => $name], ['name' => $name]);
        }
    }
}
