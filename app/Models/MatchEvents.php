<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class MatchEvents extends Model
{
    use HasFactory, HasUuids;
    protected $keyType   = 'string';
    public $incrementing = false;
    protected $table     = 'match_events';
    protected $guarded   = [];

    public function pemain(){
        return $this->belongsTo(Pemain::class, 'pemain_id');
    }
}
