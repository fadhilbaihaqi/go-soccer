<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaseGrup extends Model
{
    use HasFactory, HasUuids;
    protected $keyType   = 'string';
    public $incrementing = false;
    protected $table     = 'fase_grup';
    protected $guarded   = [];

    public function grupDetail() {
        return $this->hasMany(TurnamenGrup::class, 'fase_grup_id', 'id');
    }
}