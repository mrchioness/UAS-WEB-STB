<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('startups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('code', 6)->default('ST');
            $table->string('founder_team');
            $table->string('category');
            $table->string('batch')->default('Batch 2025');
            $table->text('description');
            $table->longText('story')->nullable();
            $table->string('logo')->nullable();
            $table->string('image')->nullable();
            $table->string('status')->default('Inkubasi Awal');
            $table->string('website_url')->nullable();
            $table->string('email')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('startups');
    }
};
