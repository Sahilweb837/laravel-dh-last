<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('google_reviews', function (Blueprint $table) {
            $table->id();
            $table->string('reviewer_name', 150);
            $table->string('reviewer_image', 500)->default('');
            $table->unsignedTinyInteger('rating')->default(5);
            $table->text('review_text');
            $table->string('review_source', 100)->default('Google');
            $table->date('review_date')->nullable();
            $table->string('guest_type', 100)->default('');
            $table->boolean('status')->default(true)->index();
            $table->integer('display_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('google_reviews');
    }
};
