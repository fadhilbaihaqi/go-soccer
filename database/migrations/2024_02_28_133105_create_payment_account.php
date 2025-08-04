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
        Schema::create('payment_account', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama');
            $table->foreignUuid('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('id_card')->nullable();
            $table->string('signature'); // String unik untuk menandakan integrasi antara akun AstraPay (account) dengan akun Merchant (merchantUserId)
            $table->string('client_id'); // Client ID yang diberikan oleh AstraPay
            $table->string('status')->default('pending'); // pending, approved, rejected, timeout
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_account');
    }
};
