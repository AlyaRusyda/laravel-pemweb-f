<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Nomor WhatsApp (opsional) dan penanda admin pengelola kategori
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 20)->nullable()->after('email');
            $table->boolean('is_admin')->default(false)->after('phone');
        });

        // Deskripsi kategori (sesuai dokumen: ubah nama maupun deskripsi)
        Schema::table('categories', function (Blueprint $table) {
            $table->text('description')->nullable()->after('slug');
        });

        // Catatan pembeli untuk penjual
        Schema::table('orders', function (Blueprint $table) {
            $table->text('note')->nullable()->after('total_price');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('note');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('description');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'is_admin']);
        });
    }
};
