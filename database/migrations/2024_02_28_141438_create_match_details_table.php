<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('match_details', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('pertandingan_id')->references('id')->on('pertandingan')->onDelete('cascade');
            $table->string('skor')->nullable();
            $table->string('cuaca')->nullable();
            $table->integer('suhu')->nullable();
            $table->integer('penonton')->nullable();
            $table->string('wasit')->nullable();
            $table->string('assisten_wasit_1')->nullable();
            $table->string('assisten_wasit_2')->nullable();
            $table->string('wasit_cadangan')->nullable();
            $table->string('penilai_wasit')->nullable();
            $table->string('match_commisioner')->nullable();
            $table->string('general_coordinator')->nullable();
            $table->string('media_officer')->nullable();
            $table->string('jersey_home')->nullable();
            $table->string('jersey_away')->nullable();
            $table->string('first_half')->nullable();
            $table->string('second_half')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('match_details');
    }
};
