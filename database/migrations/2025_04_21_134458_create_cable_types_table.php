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
        Schema::create('cable_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('part');
            $table->string('code');
            $table->string('description');
            $table->string('price');
            $table->foreignId('heat_shrink_id')->constrained('heat_shrinks')->onDelete('cascade');
            $table->string('image');
            $table->string('250_uph');
            $table->string('140_uph');
            $table->string('50_uph');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cable_types');
    }
};
