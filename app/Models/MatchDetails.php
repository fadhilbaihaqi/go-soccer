<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class MatchDetails extends Model
{
    use HasFactory, HasUuids;
    protected $keyType   = 'string';
    public $incrementing = false;
    protected $table     = 'match_details';
    protected $guarded   = [];

    public function matchEvent(){
        return $this->hasMany(MatchEvents::class, 'match_detail_id', 'id');
    }
}
