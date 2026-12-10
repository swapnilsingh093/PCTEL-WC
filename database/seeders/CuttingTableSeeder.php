<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class CuttingTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('cuttings')->insert([
            [
                'top' => 0,
                'bottom' => 1,
                'time_per_run' => 3,
            ],
            [
                'top' => 1,
                'bottom' => 5,
                'time_per_run' => 5,
            ],
            [
                'top' => 5,
                'bottom' => 12,
                'time_per_run' => 11,
            ], [
                'top' => 12,
                'bottom' =>17,
                'time_per_run' => 16,
            ], [
                'top' => 17,
                'bottom' => 25,
                'time_per_run' => 24,
            ], 
            [
                'top' => 25,
                'bottom' => 30,
                'time_per_run' => 28,
            ],
            [
                'top' => 30,
                'bottom' => 50,
                'time_per_run' => 47,
            ],
            [
                'top' => 50,
                'bottom' => 75,
                'time_per_run' => 71,
            ],
            [
                'top' => 75,
                'bottom' => 100,
                'time_per_run' => 95,
            ],
            [
                'top' => 100,
                'bottom' => 125,
                'time_per_run' => 120,
            ],
            [
                'top' => 125,
                'bottom' => 150,
                'time_per_run' => 142,
            ],
        ]);
    }
}
