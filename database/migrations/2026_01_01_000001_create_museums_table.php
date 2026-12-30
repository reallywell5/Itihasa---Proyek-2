<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('museums', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('category', ['museum', 'seni', 'budaya', 'alam', 'religius'])->default('museum');
            $table->string('status')->default('active');
            $table->string('address');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('description');
            $table->string('image')->nullable();
            $table->time('opening_time');
            $table->time('closing_time');
            $table->json('operational_hours')->nullable();
            $table->json('time_slots')->nullable();
            $table->json('facilities')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('museums');
    }
};
