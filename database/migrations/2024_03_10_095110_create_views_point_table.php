<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateViewsPointTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
            CREATE OR REPLACE VIEW views_point AS
            SELECT 
                pertandingan.turnamen_id,
                COALESCE(tim.id, tuan.id) as tim_id,
                SUM(CASE 
                    WHEN pertandingan.result = 'W-L' AND pertandingan.tim_tuan_rumah_id = tim.id THEN 1
                    WHEN pertandingan.result = 'L-W' AND pertandingan.tim_tamu_id = tim.id THEN 1
                    ELSE 0
                END) AS total_menang,
                SUM(CASE 
                    WHEN pertandingan.result = 'L-W' AND pertandingan.tim_tuan_rumah_id = tim.id THEN 1
                    WHEN pertandingan.result = 'W-L' AND pertandingan.tim_tamu_id = tim.id THEN 1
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
                    WHEN pertandingan.result = 'W-L' AND pertandingan.tim_tuan_rumah_id = tim.id THEN 1
                    WHEN pertandingan.result = 'L-W' AND pertandingan.tim_tamu_id = tim.id THEN 1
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
            GROUP BY 
                pertandingan.turnamen_id, COALESCE(tim.id, tuan.id)
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement('DROP VIEW IF EXISTS views_point');
    }
}
