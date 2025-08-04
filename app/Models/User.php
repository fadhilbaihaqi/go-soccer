<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasUuids;
    protected $keyType = 'string';
    public $incrementing = false;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    // protected $fillable = [
    //     'nama',
    //     'email',
    //     'password',
    // ];

    protected $guarded = ['id'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public static function getFullData($email)
    {
        return self::select('users.*', 'tim.id as tim_id', 'tim.nama_tim', 'tim.tahun_didirikan', 'tim.stadion', 'tim.pelatih', 'tim.asisten_pelatih', 'tim.manager_tim', 'tim.observers', 'tim.analyst', 'tim.kit_man', 'tim.messeur', 'tim.kapten_tim', 'tim.media_officer', 'tim.logo')
            ->leftJoin('tim', 'users.id', '=', 'tim.user_id')
            ->where('users.email', $email)
            ->first();
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // CREATE FUNCTION GET USER DATA AND ROLE NAME AND PAGINATION 10
    public static function getUserData()
    {
        return self::select('users.*', 'roles.name as role_name')
            ->leftJoin('roles', 'users.role_id', '=', 'roles.id')
            ->get();
    }
}
