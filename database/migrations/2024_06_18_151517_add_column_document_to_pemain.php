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
        Schema::table('pemain', function (Blueprint $table) {
            $table->string('jenis_kelamin')->after('tanggal_lahir')->nullable()->comment('Jenis Kelamin (L/P)');
            $table->string('kota_lahir')->after('jenis_kelamin')->nullable()->comment('Kota Lahir');
            $table->string('negara_lahir')->after('kota_lahir')->nullable()->comment('Negara Lahir');
            $table->string('no_hp')->after('negara_lahir')->nullable()->comment('Nomor HP');
            $table->string('email')->after('no_hp')->nullable()->comment('Email');
            $table->string('file_id_card')->nullable()->nullable()->comment('Foto KTP, SIM, atau Passport');
            $table->string('surat_keterangan')->nullable()->nullable()->comment('Foto Surat Keterangan, perjanjian pinjaman, atau lainnya');
            $table->string('akta_kelahiran')->nullable()->nullable()->comment('Foto Akete Kelahiran');
            $table->string('kartu_keluarga')->nullable()->nullable()->comment('Foto Kartu Keluarga');
            $table->string('ijazah')->nullable()->nullable()->comment('Foto Ijazah');
            $table->string('perjanjian_amatir')->nullable()->nullable()->comment('Foto Perjanjian Amatir');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pemain', function (Blueprint $table) {
            $table->dropColumn('jenis_kelamin');
            $table->dropColumn('kota_lahir');
            $table->dropColumn('negara_lahir');
            $table->dropColumn('no_hp');
            $table->dropColumn('email');
            $table->dropColumn('id_card');
            $table->dropColumn('surat_keterangan');
            $table->dropColumn('kartu_keluarga');
            $table->dropColumn('akta_kelahiran');
            $table->dropColumn('ijazah');
            $table->dropColumn('perjanjian_amatir');
        });
    }
};
