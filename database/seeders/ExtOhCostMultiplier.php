<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExtOhCostMultiplier extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('ext_oh_cost_multipliers')->updateOrInsert(
            ['id' => 5], 
            [
                'cost_multiplier' => 1.734,
                'name' => 'Labor Overhead Rate',
                'key' => 'labor_overhead_rate',
                'value' => 1.734,
                'multiplier' => 0.5,
            ]
        );
    }
}


    // [
    //     'id' => 2,
    //     'cost_multiplier' => 0.067,
    //     'name' => 'Cost Multiplier',
    //     'key' => 'cost_multiplier',
    //     'value' => 0.067,
    //     'multiplier' => null,
    // ],
    // [
    //     'id' => 3,
    //     'cost_multiplier' => 35.57,
    //     'name' => 'Labor Rate',
    //     'key' => 'labor_rate',
    //     'value' => 35.57,
    //     'multiplier' => null,
    // ],
    // [
    //     'id' => 4,
    //     'cost_multiplier' => 40,
    //     'name' => 'Margin',
    //     'key' => 'margin',
    //     'value' => 40,
    //     'multiplier' => null,
    // ],
    // [
    //     'id' => 5,
    //     'cost_multiplier' => 1.734,
    //     'name' => 'Labor Overhead Rate',
    //     'key' => 'labor_overhead_rate',
    //     'value' => 1.734,
    //     'multiplier' => 0.5,
    // ],
