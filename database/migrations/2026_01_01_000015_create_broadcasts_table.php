<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('broadcasts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('museum_id')->nullable()->constrained('museums')->nullOnDelete();
            $table->string('title');
            $table->text('message');
            $table->string('urgency')->default('info');
            $table->string('category')->default('umum');
            $table->string('target_role')->default('all');
            $table->string('display_type')->default('bell');
            $table->boolean('is_active')->default(true);
            $table->dateTime('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('broadcasts');
    }
};
