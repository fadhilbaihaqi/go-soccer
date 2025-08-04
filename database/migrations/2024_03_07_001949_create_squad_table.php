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
        Schema::create('squad', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('tim_id')->references('id')->on('tim')->onDelete('cascade');
            $table->foreignUuid('pertandingan_id')->references('id')->on('pertandingan')->onDelete('cascade');
            $table->jsonb('squad')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('squad');
    }
};
