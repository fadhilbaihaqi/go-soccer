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
        Schema::create('turnamen', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama_turnamen');
            $table->longText('deskripsi')->nullable();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->unsignedBigInteger('jenis_turnamen_id');
            $table->foreign('jenis_turnamen_id')->references('id')->on('jenis_turnamen')->onDelete('cascade');
            $table->unsignedBigInteger('biaya');
            $table->unsignedBigInteger('prize_pool');
            $table->integer('publish')->default(0);
            $table->unsignedBigInteger('jumlah_tim')->default(0);
            $table->string('contact_1');
            $table->string('contact_2')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('turnamen');
    }
};
