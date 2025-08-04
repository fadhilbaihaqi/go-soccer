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
        Schema::create('match_events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('match_detail_id')->references('id')->on('match_details')->onDelete('cascade');
            $table->foreignUuid('tim_id')->references('id')->on('tim')->onDelete('cascade');
            $table->foreignUuid('pemain_id')->references('id')->on('pemain')->onDelete('cascade');
            $table->string('waktu');
            $table->string('peristiwa');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('match_events');
    }
};
