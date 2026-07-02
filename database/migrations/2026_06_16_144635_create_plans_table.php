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
        $table->string('name');
        $table->string('slug')->unique(); // 🌟 ADD THIS LINE HERE
        $table->text('description')->nullable();
        $table->decimal('price', 8, 2);
        $table->string('billing_period'); // Ensure this matches your billing_period field
        $table->json('features')->nullable(); // Ensure this matches your features field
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
