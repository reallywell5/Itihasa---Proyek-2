<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('qr_scan_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->nullable()->constrained('transactions')->cascadeOnDelete();
            $table->foreignId('scanned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('qr_code_input');
            $table->enum('status', ['success', 'failed']);
            $table->string('message');
            $table->string('gate_incident_tag')->nullable();
            $table->text('gate_notes')->nullable();
            $table->unsignedInteger('scanned_pax')->nullable();
            $table->boolean('is_archived')->default(false)->index();
            $table->timestamp('scanned_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qr_scan_logs');
    }
};
