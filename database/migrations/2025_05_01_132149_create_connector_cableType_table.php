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
        Schema::create('connector_cableType', function (Blueprint $table) {
            $table->id();
            $table->foreignId('connector_id')->constrained('connectors')->onDelete('cascade');
            $table->foreignId('cable_type_id')->constrained('cable_types')->onDelete('cascade');
            $table->string('part')->nullable();
            $table->string('on_hand')->nullable();
            $table->string('cable_size')->nullable();
            $table->string('price')->nullable();
            $table->string('uph')->nullable();
            $table->string('connector_part_image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('connector_cableType');
    }
};
