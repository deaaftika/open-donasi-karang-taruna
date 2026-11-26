<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('program_id')->constrained()->cascadeOnDelete();
            $table->string('donor_name');
            $table->string('contact'); // email atau nomor WhatsApp
            $table->unsignedBigInteger('amount');
            $table->string('payment_method'); // transfer | qris | ewallet
            $table->boolean('is_anonymous')->default(false);
            $table->string('message')->nullable();
            $table->string('proof_path')->nullable();
            $table->string('status')->default('menunggu'); // menunggu | terverifikasi | ditolak
            $table->string('rejection_reason')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->index(['program_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
