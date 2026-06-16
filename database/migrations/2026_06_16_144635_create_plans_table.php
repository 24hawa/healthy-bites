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
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');             // e.g., "Keto Diet Plan", "Premium Fitness"
            $table->text('description');        // Details about the meal structures
            $table->decimal('price', 8, 2);     // e.g., 49.90
            $table->integer('duration_days');   // e.g., 30 for a monthly plan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
