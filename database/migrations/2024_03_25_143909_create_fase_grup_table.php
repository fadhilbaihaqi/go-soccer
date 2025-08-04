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
        Schema::create('fase_grup', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('turnamen_id')->references('id')->on('turnamen')->onDelete('cascade');
            $table->string('nama_fase');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fase_grup');
    }
};
