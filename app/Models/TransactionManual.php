<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class TransactionManual extends Model
{
    use HasFactory, HasUuids;
    protected $keyType   = 'string';
    public $incrementing = false;
    protected $table     = 'transaction_manual';
    protected $guarded   = [];

    public function tim()
    {
        return $this->belongsTo(Tim::class, 'tim_id', 'id');
    }
    public function turnamen()
    {
        return $this->belongsTo(Turnamen::class, 'turnamen_id', 'id');
    }
}
