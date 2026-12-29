<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Balasan penjual: lokasi/waktu serah terima saat menerima, atau alasan saat menolak/membatalkan
        Schema::table('orders', function (Blueprint $table) {
            $table->text('seller_note')->nullable()->after('note');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('seller_note');
        });
    }
};
