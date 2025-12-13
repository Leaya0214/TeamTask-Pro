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
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Starter, Pro, Enterprise
            $table->integer('price'); // In cents
            $table->json('features')->nullable();
            $table->integer('max_projects')->default(0); // 0 for unlimited
            $table->integer('max_team_members')->default(0);
            $table->integer('max_storage')->default(0); // In GB
            $table->enum('billing_cycle', ['monthly', 'yearly'])->default('monthly');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscription_plans');
    }
};
