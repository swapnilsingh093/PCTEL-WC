<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ext_oh_cost_multipliers', function (Blueprint $table) {
            $table->string('name')->nullable()->after('id');
            $table->string('key')->nullable()->after('name');
            $table->string('value')->nullable()->after('key');
            $table->string('multiplier')->nullable()->after('value');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ext_oh_cost_multipliers', function (Blueprint $table) {
            $table->dropColumn(['name', 'key', 'value', 'multiplier']);
        });
    }
};
