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
        Schema::create('configuration_summaries', function (Blueprint $table) {
            $table->id();
            $table->string('unique_id');
            $table->string('part_number');
            $table->foreignId('series_left_id')->nullable()->constrained('series');
            $table->foreignId('connector_left_id')->nullable()->constrained('connectors');
            $table->foreignId('cable_type_id')->nullable()->constrained('cable_types');
            $table->foreignId('series_right_id')->nullable()->constrained('series');
            $table->foreignId('connector_right_id')->nullable()->constrained('connectors');
            $table->string('cable_length')->nullable();
            $table->string('measurement_unit')->nullable();
            $table->string('product_qty');
            $table->string('price');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('configuration_summaries');
    }
};
