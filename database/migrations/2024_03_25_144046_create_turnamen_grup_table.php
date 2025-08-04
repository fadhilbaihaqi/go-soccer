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
        Schema::create('turnamen_grup', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('fase_grup_id')->references('id')->on('fase_grup')->onDelete('cascade');
            $table->foreignUuid('tim_id')->references('id')->on('tim')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('turnamen_grup');
    }
};
