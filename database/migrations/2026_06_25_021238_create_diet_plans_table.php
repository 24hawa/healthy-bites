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
    Schema::create('diet_plans', function (Blueprint $table) {
        $table->id();
        $table->string('name');         // e.g., "Dialysis Plan"
        $table->string('slug')->unique(); // e.g., "dialysis-plan"
        $table->string('icon');         // e.g., "bi-droplet-half" (Bootstrap Icon class)
        $table->text('description');    // The subtitle summary
        $table->json('features');       // Store bullet items like ["Low sodium", "Controlled potassium"]
        $table->string('badge_color')->default('#ff9f43'); // Keep your custom color accents manageable!
        $table->timestamps();
    });
}
};
