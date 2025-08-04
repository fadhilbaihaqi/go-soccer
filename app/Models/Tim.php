<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Tim extends Model
{
    use HasFactory, HasUuids;
    protected $keyType   = 'string';
    public $incrementing = false;
    protected $table     = 'tim';
    protected $guarded   = [];

    public static function getTim($userId, $roleId)
    {
        // Inisialisasi query builder dari model
        $builder = self::query();

        // Jika role_id adalah 3, kita mencari berdasarkan role_id
        if ($roleId == 3) {
            $builder->where('user_id', $userId);
        }

        // Kembalikan hasil dengan pagination
        return $builder->get();
    }
    public static function getFullData($id) {
        return self::with(['pemain', 'user', 'manualTrx'])->find($id);
    }
    public function pemain() {
        return $this->hasMany(Pemain::class, 'tim_id');
    }
    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function manualTrx() {
        return $this->hasMany(TransactionManual::class, 'tim_id');
    }
}
