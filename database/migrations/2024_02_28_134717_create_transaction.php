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
        Schema::create('transaction', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('payment_account_id')->references('id')->on('payment_account')->onDelete('cascade');
            $table->string('invoice_number')->nullable();
            $table->string('merchant_transaction_id'); //  Kode unik transaksi Merchant yang dicatat di Merchant	
            $table->string('amount');
            $table->string('status')->default('pending'); // pending, approved, rejected, timeout
            $table->date('start_at');
            $table->date('expired_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction');
    }
};
