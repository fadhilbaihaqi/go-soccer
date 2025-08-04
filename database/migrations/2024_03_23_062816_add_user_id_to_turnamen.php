<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('turnamen', function (Blueprint $table) {
            $table->uuid('user_id')->nullable();
            $table->string('qris_foto')->nullable();
            $table->string('tipe_pembayaran')->nullable();
            $table->string('no_rekening')->nullable();
            $table->string('atas_nama')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('user_id', 'qris_foto', 'tipe_pembayaran', 'no_rekening', 'atas_nama')) {
            Schema::table('turnamen', function (Blueprint $table) {
                $table->dropColumn('user_id');
                $table->dropColumn('qris_foto');
                $table->dropColumn('tipe_pembayaran');
                $table->dropColumn('no_rekening');
                $table->dropColumn('atas_nama');
            });
        }
    }
};
