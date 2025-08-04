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
        Schema::table('turnamen', function (Blueprint $table) {
            $table->boolean('is_round32')->default(false)->nullable();
            $table->boolean('is_round16')->default(false)->nullable();
            $table->boolean('is_round8')->default(false)->nullable();
            $table->boolean('semi_final')->default(true)->nullable();
            $table->boolean('bronze_match')->default(false)->nullable();
            $table->boolean('final')->default(true)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('turnamen', function (Blueprint $table) {
            $table->dropColumn(['is_round32', 'is_round16', 'is_round8', 'semi_final', 'bronze_match', 'final']);
        });
    }
};
