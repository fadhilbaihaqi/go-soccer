<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        DB::statement("
            CREATE OR REPLACE VIEW views_point_grup AS
            SELECT 
                fase_grup.nama_fase as nama_grup,
                pertandingan.turnamen_id,
                turnamen_grup.tim_id,
                SUM(CASE 
                    WHEN pertandingan.result = 'W-L' AND pertandingan.tim_tuan_rumah_id = turnamen_grup.tim_id THEN 1
                    WHEN pertandingan.result = 'L-W' AND pertandingan.tim_tamu_id = turnamen_grup.tim_id THEN 1
                    ELSE 0
                END) AS total_menang,
                SUM(CASE 
                    WHEN pertandingan.result = 'L-W' AND pertandingan.tim_tuan_rumah_id = turnamen_grup.tim_id THEN 1
                    WHEN pertandingan.result = 'W-L' AND pertandingan.tim_tamu_id = turnamen_grup.tim_id THEN 1
                    ELSE 0
                END) AS total_kalah,
                SUM(CASE 
                    WHEN pertandingan.result = 'D-D' THEN 1
                    ELSE 0
                END) AS total_draw,
                SUM(CASE 
                    WHEN pertandingan.result IS NOT NULL THEN 1
                    ELSE 0
                END) AS total_main,
                (SUM(CASE 
                    WHEN pertandingan.result = 'W-L' AND pertandingan.tim_tuan_rumah_id = turnamen_grup.tim_id THEN 1
                    WHEN pertandingan.result = 'L-W' AND pertandingan.tim_tamu_id = turnamen_grup.tim_id THEN 1
                    ELSE 0
                END) * 3) +
                (SUM(CASE 
                    WHEN pertandingan.result = 'D-D' THEN 1
                    ELSE 0
                END) * 1) AS point
            FROM 
                pertandingan
            LEFT JOIN
                tim ON pertandingan.tim_tuan_rumah_id = tim.id OR pertandingan.tim_tamu_id = tim.id
            LEFT JOIN
                tim AS tuan ON pertandingan.tim_tuan_rumah_id = tuan.id
            INNER JOIN
                fase_grup ON pertandingan.turnamen_id = fase_grup.turnamen_id
            INNER JOIN
                turnamen_grup ON fase_grup.id = turnamen_grup.fase_grup_id
            GROUP BY 
                fase_grup.nama_fase, pertandingan.turnamen_id, turnamen_grup.tim_id
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement('DROP VIEW IF EXISTS views_point_grup');
    }
};
