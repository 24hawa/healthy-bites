<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAdminAndPlanFieldsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // 1. Adds admin checkbox flag (defaults to false so customers aren't admins)
            $table->boolean('is_admin')->default(false)->after('password');
            
            // 2. Adds plan tracker that links to your plans table (nullable because guests/new users don't have a plan yet)
            $table->unsignedBigInteger('plan_id')->nullable()->after('is_admin');
            
            // Optional: If you want database-level integrity linking to a 'plans' table
            // $table->foreign('plan_id')->references('id')->on('plans')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_admin', 'plan_id']);
        });
    }
}