<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('museum_id')->constrained('museums')->cascadeOnDelete();
            $table->foreignId('promo_id')->nullable()->constrained('promos')->nullOnDelete();
            $table->string('promo_code')->nullable();
            $table->string('nama_penanggung_jawab');
            $table->string('nama_rombongan')->nullable();
            $table->unsignedInteger('jumlah_anggota');
            $table->boolean('is_rombongan')->default(false);
            $table->boolean('is_offline')->default(false);
            $table->json('manifest')->nullable();
            $table->string('kota_asal');
            $table->string('no_hp');
            $table->date('visit_date');
            $table->string('time_slot')->nullable();
            $table->unsignedInteger('total_price')->default(0);
            $table->unsignedInteger('discount_amount')->default(0);
            $table->string('status')->default('pending');
            $table->unsignedTinyInteger('reschedule_count')->default(0);
            $table->date('original_visit_date')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
