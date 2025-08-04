<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Squad extends Model
{
    use HasFactory, HasUuids;
    protected $keyType   = 'string';
    public $incrementing = false;
    protected $table     = 'squad';
    protected $guarded   = [];
    

    public function tim()
    {
        return $this->belongsTo(Tim::class, 'tim_id');
    }
}
