<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class Turnamen extends Model
{
    use HasFactory, HasUuids;
    protected $keyType   = 'string';
    public $incrementing = false;
    protected $table     = 'turnamen';
    protected $guarded   = [];

    // ============================== //
    // FUNCTION JENIS TURNAMEN
    // ============================== //
    public function jenisTurnamen()
    {
        return $this->belongsTo(JenisTurnamen::class, 'jenis_turnamen_id');
    }

    // ============================== //
    // FUNCTION PERTANDINGAN
    // ============================== //
    public function pertandingan()
    {
        return $this->hasMany(Pertandingan::class, 'turnamen_id', 'id');
    }

    // ============================== //
    // FUNCTION PENDAFTAR
    // ============================== //
    public function pendaftar()
    {
        return $this->hasMany(Pendaftaran::class, 'turnamen_id', 'id');
    }


    // ============================== //
    // FUNCTION GET TURNAMEN
    // ============================== //
    public static function getTurnamen($date, $status, $search = null)
    {
        $builder = self::with(['pendaftar'])->where('publish', 1);

        if ($search) {
            $builder->where('nama_turnamen', 'LIKE', "%$search%");
        }

        switch ($status) {
            case 'open':
                $builder->where('tanggal_mulai', '>', $date)
                    ->orderBy('tanggal_mulai', 'asc');
                break;
            case 'going':
                $builder->whereDate('tanggal_mulai', '<=', $date)
                    ->whereDate('tanggal_selesai', '>=', $date)
                    ->orderBy('tanggal_mulai', 'asc');
                break;
            default:
                $builder->where('tanggal_selesai', '<', $date)
                    ->orderBy('tanggal_selesai', 'desc')
                    ->paginate(10);
                break;
        }

        return $builder->get();
    }

    public static function getAllTurnamen($search = null)
    {
        $builder = self::with('jenisTurnamen')->whereDate('tanggal_selesai', '>=', date('Y-m-d'))->where('publish', 1)->where('nama_turnamen', 'LIKE', "%$search%");
        return $builder->orderBy('tanggal_mulai', 'asc')->get();
    }


    // ========================================= //
    // FUNCTION GET PERTANDINGAN BY TURNAMEN ID
    // ========================================= //
    public static function getPertandinganByTurnamenId($id, $lastMatch = false, $result = null)
    {
        $query = self::where('id', $id)
            ->firstOrFail()
            ->pertandingan()
            ->with([
                'timTamu' => function ($timTamu) {
                    $timTamu->select('id', 'nama_tim', 'logo');
                },
                'tuanRumah' => function ($tuanRumah) {
                    $tuanRumah->select('id', 'nama_tim', 'logo');
                },
            ]);

        if ($lastMatch) {

            $query->whereNotNull('result')
                ->orderBy('tanggal', 'desc');
        } else {
            $query->whereNull('result')
                ->orderBy('tanggal', 'asc');
        }
        return $query->get();
    }

    // ========================================= //
    // FUNCTION GET MANUAL TRANSAKSI BY TURNAMEN ID
    // ========================================= //
    public function manualTrx()
    {
        return $this->hasMany(TransactionManual::class, 'turnamen_id', 'id');
    }

    // ========================================= //
    // FUNCTION GET MANUAL TRANSAKSI ASTRAPAY
    // ========================================= //
    public function astrapayTrx()
    {
        return $this->hasMany(TransactionAstrapay::class, 'turnamen_id', 'id');
    }

    // ========================================= //
    // FUNCTION GET MANUAL TRANSAKSI BY TURNAMEN ID
    // ========================================= //
    public function faseGrup()
    {
        return $this->hasMany(FaseGrup::class, 'turnamen_id', 'id');
    }


    // ========================================= //
    // FUNCTION GET FULL DETAIL TURNAMEN
    // ========================================= //
    public static function getFullDetailTurnamen($id)
    {
        $data = self::with([
            'pertandingan',
            'pendaftar' => function ($pendaftar) {
                $pendaftar->with(['tim' => function ($tim) {
                    $tim->select('id', 'nama_tim', 'logo');
                }]);
            },
            'manualTrx' => function ($manual) {
                $manual->with(['tim' => function ($tim) {
                    $tim->select('id', 'nama_tim', 'logo');
                }]);
            },
            'astrapayTrx' => function ($manual) {
                $manual->with(['tim' => function ($tim) {
                    $tim->select('id', 'nama_tim', 'logo');
                }]);
            },
            'faseGrup' => function ($grup) {
                $grup->with(['grupDetail' => function ($gd) {
                    $gd->with(['tim' => function ($tim) {
                        $tim->select('id', 'nama_tim', 'logo');
                    }]);
                }]);
            }
        ])->find($id);
        return $data;
    }

    // ========================================= //
    // FUNCTION GET DETAIL TURNAMEN WITH PENDAFTAR
    // ========================================= //
    public static function getDetailTurnamen($id)
    {
        $data = self::with(['jenisTurnamen', 'pendaftar' => function ($query) {
            $query->where('pembayaran', 1)->with('tim');
        }])->find($id);
        return $data;
    }

    // ========================================= //
    // FUNCTION GET FULL DETAIL TURNAMEN
    // ========================================= //
    public static function getPendaftaranTurnamen($userId)
    {
        $data = self::leftJoin('pendaftaran', 'turnamen.id', '=', 'pendaftaran.turnamen_id')
            ->where('pendaftaran.user_id', $userId)
            ->get(['turnamen.*']);

        return $data;
    }
}
