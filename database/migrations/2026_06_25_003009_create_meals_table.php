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
        Schema::create('meals', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category'); // breakfast, lunch, dinner
            $table->string('image')->nullable(); // stores image path or filename
            $table->string('price')->default('6.90'); // standard layout fallback price
            $table->text('description');

            // Nutritional value metrics
            $table->integer('calories');
            $table->integer('protein');
            $table->integer('carbs');
            $table->integer('fat');

            // Tags panel stored as JSON array (e.g., ["Balanced", "Gluten-Free"])
            $table->json('tags')->nullable();

            // Diet mapping criteria for filters (e.g., ["wellness", "fitness"])
            $table->json('diets')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meals');
    }
};