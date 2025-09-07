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
        Schema::create('restaurants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('address');
            $table->string('phone');
            $table->string('email');
            $table->string('logo')->nullable();
            $table->string('cover_image')->nullable();
            $table->json('delivery_areas')->nullable(); // Store delivery zones as JSON
            $table->decimal('delivery_fee', 8, 2)->default(2.99);
            $table->integer('min_order_amount')->default(0);
            $table->integer('estimated_delivery_time')->default(30); // in minutes
            $table->boolean('is_active')->default(true);
            $table->json('operating_hours')->nullable(); // Store hours as JSON
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('restaurants');
    }
};
