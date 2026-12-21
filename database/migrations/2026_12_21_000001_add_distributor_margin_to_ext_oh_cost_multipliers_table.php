<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! DB::table('ext_oh_cost_multipliers')->where('key', 'distributor_margin')->exists()) {
            DB::table('ext_oh_cost_multipliers')->insert([
                'cost_multiplier' => '0',
                'name' => 'Distributor Margin (%)',
                'key' => 'distributor_margin',
                'value' => '34',
                'multiplier' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('ext_oh_cost_multipliers')
            ->where('key', 'distributor_margin')
            ->delete();
    }
};
