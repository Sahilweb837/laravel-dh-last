<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('slug', 150)->unique();
            $table->string('short_title', 255);
            $table->string('room_count_label', 50)->default('');
            $table->text('description');
            $table->string('hero_image', 500)->default('');
            $table->string('card_image', 500)->default('');
            $table->json('gallery')->nullable();
            $table->json('amenities')->nullable();
            $table->decimal('price_per_night', 10, 2)->nullable();
            $table->unsignedTinyInteger('max_guests')->default(2);
            $table->string('bed_type', 100)->nullable();
            $table->string('size_sqft', 50)->nullable();
            $table->string('view_type', 100)->default('Dhauladhar Mountain View');
            $table->string('booking_url', 500)->default('https://asiatech.in/booking_engine/index3?token=NTc3MQ==');
            $table->string('meta_title', 255)->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->integer('display_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
