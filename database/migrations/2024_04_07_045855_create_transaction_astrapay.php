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
        Schema::create('transaction_astrapay', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('partner_reference_no');
            $table->uuid('mid');
            $table->uuid('client_id');
            $table->string('x_timestamp')->nullable();
            $table->uuid('user_id')->nullable();
            $table->string('harga')->nullable();
            $table->bigInteger('external_id')->nullable();
            $table->string('latest_transaction_status')->nullable();
            $table->string('finished_time')->nullable();
            $table->string('astrapay_trx_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_astrapay');
    }
};
