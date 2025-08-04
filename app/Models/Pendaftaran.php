<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory, HasUuids;
    public $incrementing = false;
    protected $table     = 'pendaftaran';
    protected $guarded   = [];

    public static function getMyTurnamen($id, $status = '', $paginate = 10)
    {
        $builder = self::select('turnamen.*', 'pendaftaran.pembayaran');
        $builder->join('turnamen', 'pendaftaran.turnamen_id', '=', 'turnamen.id');
        $builder->where('pendaftaran.user_id', $id);

        if ($status == 'open') {
            $builder->where('turnamen.tanggal_mulai', '>', date('Y-m-d'));
        } else if ($status == 'going') {
            $builder->where('turnamen.tanggal_mulai', '<=', date('Y-m-d'))
                ->where('turnamen.tanggal_selesai', '>=', date('Y-m-d'));
        }

        return $builder->paginate($paginate);
    }

    public function tim()
    {
        return $this->belongsTo(Tim::class, 'tim_id');
    }
    public function turnamen()
    {
        return $this->belongsTo(Turnamen::class, 'turnamen_id');
    }

    public static function getPendaftar($id)
    {
        $builder = self::select('tim.id', 'tim.nama_tim');
        $builder->join('tim', 'pendaftaran.tim_id', '=', 'tim.id');
        $builder->where('pendaftaran.turnamen_id', $id);
        return $builder->get();
    }
}
