<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->string('payment_provider', 30)->nullable()->after('status');
            $table->string('payment_id', 100)->nullable()->index()->after('payment_provider');
            $table->string('payment_status', 30)->nullable()->after('payment_id');
            $table->text('pix_copy_paste')->nullable()->after('payment_status');
            $table->text('pix_qr_code_base64')->nullable()->after('pix_copy_paste');
            $table->timestamp('payment_expires_at')->nullable()->after('pix_qr_code_base64');
            $table->timestamp('paid_at')->nullable()->after('payment_expires_at');
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn([
                'payment_provider',
                'payment_id',
                'payment_status',
                'pix_copy_paste',
                'pix_qr_code_base64',
                'payment_expires_at',
                'paid_at',
            ]);
        });
    }
};
