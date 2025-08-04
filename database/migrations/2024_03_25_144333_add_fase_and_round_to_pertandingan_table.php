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
        Schema::table('pertandingan', function (Blueprint $table) {
            $table->foreignUuid('fase_grup_id')->nullable()->references('id')->on('fase_grup')->onDelete('cascade');
            $table->string('round')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pertandingan', function (Blueprint $table) {
            $table->dropForeign(['fase_id']);
            $table->dropColumn(['fase_id', 'round']);
        });
    }
};
