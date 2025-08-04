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
        Schema::create('pemain', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('id_card')->unique();
            $table->string('slug')->unique();
            $table->string('nama_lengkap');
            $table->string('nama_punggung');
            $table->foreignUuid('tim_id')->references('id')->on('tim')->onDelete('cascade');
            $table->integer('usia');
            $table->string('kebangsaan');
            $table->date('tanggal_lahir');
            $table->string('posisi');
            $table->string('posisi_main');
            $table->integer('tinggi')->nullable();
            $table->integer('berat')->nullable();
            $table->string('kaki_preferensi')->nullable();
            $table->unsignedInteger('no_punggung')->nullable();
            $table->unsignedInteger('total_gol')->nullable();
            $table->unsignedInteger('total_assists')->nullable();
            $table->unsignedInteger('total_kartu_kuning')->nullable();
            $table->unsignedInteger('total_kartu_merah')->nullable();
            $table->string('foto')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemain');
    }
};
