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
        Schema::table('configuration_summaries', function (Blueprint $table) {
            // Add column cable_raw_length in table configuration_summaries
            $table->string('cable_raw_length')->nullable()->after('price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('configuration_summaries', function (Blueprint $table) {
            $table->dropColumn('cable_raw_length');
        });
    }
};
