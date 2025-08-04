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
        Schema::create('pertandingan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->unsignedBigInteger('jenis_turnamen_id')->nullable();
            $table->foreign('jenis_turnamen_id')->references('id')->on('jenis_turnamen')->onDelete('cascade');
            $table->date('tanggal');
            $table->time('waktu');
            $table->string('stadion');
            $table->string('result')->nullable();
            $table->unsignedInteger('skor_tuan_rumah')->default(0);
            $table->unsignedInteger('skor_tamu')->default(0);
            $table->foreignUuid('turnamen_id')->references('id')->on('turnamen')->onDelete('cascade');
            $table->foreignUuid('tim_tuan_rumah_id')->references('id')->on('tim')->onDelete('cascade');
            $table->foreignUuid('tim_tamu_id')->references('id')->on('tim')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pertandingan');
    }
};
