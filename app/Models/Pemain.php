<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Pemain extends Model
{
    use HasFactory, HasUuids;
    protected $keyType   = 'string';
    public $incrementing = false;
    protected $table     = 'pemain';
    protected $guarded   = [];


    public static function getPemain($timId)
    {
        // Inisialisasi query builder dari model
        $builder = self::query();

        if ($timId != null) {
            $builder->where('tim_id', $timId);
        } else {
            $builder->orderBy('tim_id', 'asc');
        }

        // Kembalikan hasil dengan pagination
        return $builder->get();
    }
    public static function getPemainDetail($id)
    {
        $builder = self::query()->find($id);

        return $builder;

    }

    public static function getEligiblePlayers($ageGroup, $timId = null)
    {
        // Ambil data pendaftaran berdasarkan tim_id
        $pendaftaran = Pendaftaran::where('tim_id', $timId)->first();

        // Jika pendaftaran tidak ditemukan, kembalikan pemain kosong
        if (!$pendaftaran) {
            return collect(); // Mengembalikan koleksi kosong jika pendaftaran tidak ada
        }

        // Tentukan urutan kategori usia yang valid
        $ageGroupsOrder = ['senior', 'u23', 'u21', 'u18', 'u16', 'u14', 'u12', 'u10', 'u8'];

        // Jika age_groups adalah 'Senior', tampilkan semua pemain
        if ($pendaftaran->age_groups == 'senior') {
            return self::where('tim_id', $timId)->get(); // Mengambil semua pemain jika kategori 'senior'
        }

        // Tentukan posisi dari kategori age_groups pada array
        $startAgeIndex = array_search($pendaftaran->age_groups, $ageGroupsOrder);

        // Jika kategori tidak ditemukan (misal, nilai age_groups tidak valid)
        if ($startAgeIndex === false) {
            return collect(); // Mengembalikan koleksi kosong jika tidak valid
        }

        // Ambil pemain yang sesuai dengan kategori usia yang lebih besar atau sama dengan yang terdaftar
        return self::where('tim_id', $timId)
            ->whereIn('age_groups', array_slice($ageGroupsOrder, $startAgeIndex)) // Filter berdasarkan urutan age_groups
            ->get();
    }
}
