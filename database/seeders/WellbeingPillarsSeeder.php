<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WellbeingPillarsSeeder extends Seeder
{
    public function run(): void
    {
        $items = ['Physical','Mental','Social','Financial','Emotional'];
        foreach ($items as $name) {
            DB::table('wellbeing_pillars')->updateOrInsert(['name' => $name], ['name' => $name]);
        }
    }
}
