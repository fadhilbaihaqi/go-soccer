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
        Schema::create('transaction_manual', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('tim_id')->references('id')->on('tim')->onDelete('cascade');
            $table->foreignUuid('turnamen_id')->references('id')->on('turnamen')->onDelete('cascade');
            $table->string('foto')->nullable();
            $table->boolean('status')->nullable();
            $table->unsignedBigInteger('nominal')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_manual');
    }
};
