<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Pertandingan extends Model
{
    use HasFactory, HasUuids;
    protected $keyType   = 'string';
    public $incrementing = false;
    protected $table     = 'pertandingan';
    protected $guarded   = [];

    public function turnamen()
    {
        return $this->belongsTo(Turnamen::class, 'turnamen_id');
    }

    public function timTamu()
    {
        return $this->belongsTo(Tim::class, 'tim_tamu_id', 'id');
    }

    public function tuanRumah()
    {
        return $this->belongsTo(Tim::class, 'tim_tuan_rumah_id', 'id');
    }

    public function matchDetail()
    {
        return $this->belongsTo(MatchDetails::class, 'id', 'pertandingan_id');
    }

    public static function matchDetails($id) {
        $query = self::with(['turnamen' => function ($turnamen) {
            $turnamen->select('id', 'nama_turnamen');
        },'tuanRumah' => function ($tuanRumah) {
            $tuanRumah->select('id', 'nama_tim', 'logo');
        }, 'timTamu' => function ($timTamu) {
            $timTamu->select('id', 'nama_tim', 'logo');
        }, 'matchDetail' => function($detail) {
            $detail->with(['matchEvent' => function($event) {
                $event->with(['pemain' => function($pemain) {
                    $pemain->select('id', 'nama_punggung', 'nama_lengkap', 'no_punggung');
                }]);
            }]);
        }])->find($id);

        return $query;
    }
}
