<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class StrippingTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('strippings')->insert([
            [
            'name' => 'single_sided',
            'value' => 15,
            ],
            [
                'name' => 'double_sided',
                'value' => 20,
            ],
        ]);
    }
}
