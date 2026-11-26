<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fund_reports', function (Blueprint $table) {
            $table->string('recipient', 100)->nullable()->after('title');
            $table->string('method', 20)->default('transfer')->after('recipient'); // transfer | tunai
            $table->string('proof_path')->nullable()->after('photo_path');          // bukti privat (admin saja)
            $table->unsignedBigInteger('recorded_by')->nullable()->after('proof_path');
            $table->string('status', 20)->default('tercatat')->after('recorded_by'); // tercatat | dibatalkan
            $table->string('cancel_reason')->nullable()->after('status');
            $table->timestamp('cancelled_at')->nullable()->after('cancel_reason');
            $table->unsignedBigInteger('cancelled_by')->nullable()->after('cancelled_at');
        });
    }

    public function down(): void
    {
        Schema::table('fund_reports', function (Blueprint $table) {
            $table->dropColumn([
                'recipient', 'method', 'proof_path', 'recorded_by',
                'status', 'cancel_reason', 'cancelled_at', 'cancelled_by',
            ]);
        });
    }
};