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
        Schema::create('tim', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama_tim');
            $table->string('alamat');
            $table->foreignUuid('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->integer('tahun_didirikan');
            $table->string('stadion')->nullable();
            $table->string('media_officer')->nullable();
            $table->string('foto_media_officer')->nullable();
            $table->string('observers')->nullable();
            $table->string('foto_observers')->nullable();
            $table->string('analyst')->nullable();
            $table->string('foto_analyst')->nullable();
            $table->string('manager_tim')->nullable();
            $table->string('foto_manager_tim')->nullable();
            $table->string('kit_man')->nullable();
            $table->string('foto_kit_man')->nullable();
            $table->string('pelatih');
            $table->string('foto_pelatih')->nullable();
            $table->string('asisten_pelatih')->nullable();
            $table->string('foto_asisten_pelatih')->nullable();
            $table->string('messeur')->nullable();
            $table->string('foto_messeur')->nullable();
            $table->string('kapten_tim');
            $table->string('foto_kapten_tim')->nullable();
            $table->text('about')->nullable();
            $table->string('logo')->default('default.png');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tim');
    }
};
