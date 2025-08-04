<?php

namespace App\Http\Controllers;

use App\Models\Squad;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class LineUpController extends Controller
{
    public function store(Request $request)
    {
        $param = $request->all();
        // Memfilter kunci yang mengandung nilai pemain
        $pemainKeys = array_filter(array_keys($param), function ($key) {
            return strpos($key, 'pemain') === 0; // Mengembalikan true jika key dimulai dengan 'pemain'
        });
        // Jika sudah ada datanya
        $exist = Squad::where('tim_id', $param['tim_id_line_up'])->where('pertandingan_id', $param['pertandingan_id']);
        if ($exist->count() > 0) {
            $exist->delete();
        }
        // Validasi
        $rules = [];
        foreach ($pemainKeys as $key => $value) {
            $rules[$value] = 'required';
        }
        $valpemain = $request->validate($rules);
        // Mengambil data pemain berdasarkan kunci yang telah difilter
        $dataPemain = array_intersect_key($param, array_flip($pemainKeys));
        $arrObjectPemain = [];

        foreach ($dataPemain as $key => $value) {
            $parts = explode('#', $value);
            if ($parts[0] !== 'NOT-PLAYED') { // Hanya memasukkan pemain yang statusnya bukan 'NOT-played'
                $arrObjectPemain[] = (object)[
                    'pemain_id' => $parts[3],
                    'no_punggung' => $parts[2],
                    'nama_pemain' => $parts[1],
                    'status' => $parts[0]
                ];
            }
        }
        $storePemain = json_encode($arrObjectPemain ? $arrObjectPemain : []);
        $store = [
            'pertandingan_id' => $param['pertandingan_id'],
            'tim_id' => $param['tim_id_line_up'],
            'squad' => $storePemain,
        ];

        try {
            Squad::create($store);
            return back()->with('success', 'Data berhasil diubah');
        } catch (\Throwable $th) {
            return back()->with('error', $th->getMessage());
        }
    }
    public function update(Request $request, $id) {}
}
