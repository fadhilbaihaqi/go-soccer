<?php

namespace App\Http\Controllers;

use App\Models\MatchEvents;
use Illuminate\Http\Request;
use App\Models\Pemain;
use App\Models\Pendaftaran;
use App\Models\Posisi;
use App\Models\Squad;
use Exception;
use Illuminate\Support\Facades\Storage;

class PemainController extends Controller
{


    // ============================== //
    // FUNCTION STAFF DETAILS
    // ============================== //
    public function staff_details()
    {
        try {
            return view('pemain.staff_details');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION INDEX
    // ============================== //
    public function index()
    {
        try {
            $pemain = Pemain::getPemain(session('user')->tim_id);
            $posisi = Posisi::get();
            return view('backend.pemain.index', [
                'title'  => 'Pemain',
                'pemain' => $pemain,
                'posisi' => $posisi,
            ]);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION CREATE
    // ============================== //
    public function create()
    {
        try {
            return back()->with('error', "page not found");
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION STORE
    // ============================== //
    public function store(Request $request)
    {
        try {
            // VALIDATE REQUEST
            $request->validate([
                'nama_lengkap'    => 'required|string|max:255',
                'jenis_kelamin'   => 'required|string|max:255',
                'kota_lahir'      => 'required|string|max:255',
                'negara_lahir'    => 'required|string|max:255',
                'nama_punggung'   => 'required|string|max:255',
                'kaki_preferensi' => 'required|string|max:255',
                'tanggal_lahir'   => 'required|date',
                'posisi'          => 'required|string|max:255',
                'kebangsaan'      => 'required|string',
                'no_punggung'     => 'required|integer|max:255',
                'tinggi'          => 'required|integer|max:255',
                'berat'           => 'required|integer|max:255',
                'id_card'         => 'required|string|max:255|unique:pemain',
                'foto'            => 'required|image|mimes:jpeg,png,jpg|max:5120', // 5 MB (5120 kilobytes)
                'file_id_card'    => 'required|mimes:jpeg,png,jpg,pdf|max:5120', // 5 MB (5120 kilobytes)
                'akta_kelahiran'  => 'required|mimes:jpeg,png,jpg,pdf|max:5120', // 5 MB (5120 kilobytes)
                'kartu_keluarga'  => 'required|mimes:jpeg,png,jpg,pdf|max:5120', // 5 MB (5120 kilobytes)
                'ijazah'          => 'required|mimes:jpeg,png,jpg,pdf|max:5120', // 5 MB (5120 kilobytes)
                'age_groups'      => 'required',
            ]);


            $data                = $request->all();
            $tahunLahir          = substr($data['tanggal_lahir'], 0, 4);
            $data['tim_id']      = session('user')->tim_id;
            $data['posisi_main'] = $data['posisi'];
            $data['slug']        = $this->helper->generateRandomString(5);
            $data['usia']        = abs(date('Y') - (int)$tahunLahir);

            // CHECK DIRECTORY EXIST OR NOT
            if (!Storage::exists('public/assets/pemain/' . $data['tim_id'])) {
                Storage::makeDirectory('public/assets/pemain/' . $data['tim_id']);
            }

            // STORE FILE
            $data['foto']           = $request->file('foto')->store('assets/pemain/' . $data['tim_id'], 'public');
            $data['file_id_card']   = $request->file('file_id_card')->store('assets/pemain/' . $data['tim_id'], 'public');
            $data['akta_kelahiran'] = $request->file('akta_kelahiran')->store('assets/pemain/' . $data['tim_id'], 'public');
            $data['kartu_keluarga'] = $request->file('kartu_keluarga')->store('assets/pemain/' . $data['tim_id'], 'public');
            $data['ijazah']         = $request->file('ijazah')->store('assets/pemain/' . $data['tim_id'], 'public');

            if ($request->file('surat_keterangan')) {
                $data['surat_keterangan'] = $request->file('surat_keterangan')->store('assets/pemain/' . $data['tim_id'], 'public');
            }

            if ($request->file('perjanjian_amatir')) {
                $data['perjanjian_amatir'] = $request->file('perjanjian_amatir')->store('assets/pemain/' . $data['tim_id'], 'public');
            }

            // CREATE DATA TO DATABASE
            Pemain::create($data);

            return redirect()->back()->with('success', 'Data berhasil ditambahkan');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION EDIT
    // ============================== //
    public function edit($id)
    {
        try {
            return back()->with('error', "page not found");
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION UPDATE
    // ============================== //
    public function update(Request $request, $id)
    {
        try {
            // VALIDATE
            $request->validate([
                'nama_lengkap'    => 'required|string|max:255',
                'jenis_kelamin'   => 'required|string|max:255',
                'kota_lahir'      => 'required|string|max:255',
                'negara_lahir'    => 'required|string|max:255',
                'nama_punggung'   => 'required|string|max:255',
                'kaki_preferensi' => 'required|string|max:255',
                'tanggal_lahir'   => 'required|date',
                'posisi'          => 'required|string|max:255',
                'kebangsaan'      => 'required|string',
                'no_punggung'     => 'required|integer|max:255',
                'tinggi'          => 'required|integer|max:255',
                'berat'           => 'required|integer|max:255',
                'id_card'         => 'required|string|max:255',
                'age_groups'      => 'required',
            ]);

            // CHECK ID CARD IF EXISTS
            $idCard = Pemain::select('id_card')
                ->where('id', '!=', $id)
                ->where('id_card', $request->id_card)
                ->count();

            // VALIDATION ID CARD IF EXISTS ON DATABASE
            if ($idCard > 0) {
                return back()->with('error', 'ID Card sudah digunakan');
            }


            $timId  = session('user')->tim_id;
            $data   = $request->all();
            $pemain = Pemain::findOrFail($id);

            $tahunLahir          = substr($data['tanggal_lahir'], 0, 4);
            $data['usia']        = abs(date('Y') - (int)$tahunLahir);
            $data['posisi_main'] = $data['posisi'];

            // VALIDASI JIKA ID CARD TIDAK DENGAN ID CARD YANG LAMA
            if ($pemain->id_card != $data['id_card']) {
                $request->validate([
                    'id_card' => 'required|string|max:255|unique:pemain',
                ]);
            }

            // UPDATE FOTO IF EXISTS
            if ($request->file('foto')) {
                $request->validate([
                    'foto' => 'required|image|mimes:jpeg,png,jpg|max:5120', // 5 MB (5120 kilobytes)
                ]);
                // UNLINK FOTO
                if ($pemain->foto && file_exists(storage_path('app/public/' . $pemain->foto))) {
                    Storage::delete('public/' . $pemain->foto);
                }

                $data['foto'] = $request->file('foto')->store('assets/pemain/' . $timId, 'public');
            }

            // UPDATE FILE ID CARD IF EXISTS
            if ($request->file('file_id_card')) {
                $request->validate([
                    'file_id_card' => 'required|mimes:jpeg,png,jpg,pdf|max:5120', // 5 MB (5120 kilobytes)
                ]);
                // UNLINK FILE ID CARD
                if ($pemain->file_id_card && file_exists(storage_path('app/public/' . $pemain->file_id_card))) {
                    Storage::delete('public/' . $pemain->file_id_card);
                }

                $data['file_id_card'] = $request->file('file_id_card')->store('assets/pemain/' . $timId, 'public');
            }


            // UPDATE AKTA KELAHIRAN IF EXISTS
            if ($request->file('akta_kelahiran')) {
                $request->validate([
                    'akta_kelahiran' => 'required|mimes:jpeg,png,jpg,pdf|max:5120', // 5 MB (5120 kilobytes)
                ]);
                // UNLINK AKTA KELAHIRAN
                if ($pemain->akta_kelahiran && file_exists(storage_path('app/public/' . $pemain->akta_kelahiran))) {
                    Storage::delete('public/' . $pemain->akta_kelahiran);
                }

                $data['akta_kelahiran'] = $request->file('akta_kelahiran')->store('assets/pemain/' . $timId, 'public');
            }

            // UPDATE KARTU KELUARGA IF EXISTS
            if ($request->file('kartu_keluarga')) {
                $request->validate([
                    'kartu_keluarga' => 'required|mimes:jpeg,png,jpg,pdf|max:5120', // 5 MB (5120 kilobytes)
                ]);
                // UNLINK KARTU KELUARGA
                if ($pemain->kartu_keluarga && file_exists(storage_path('app/public/' . $pemain->kartu_keluarga))) {
                    Storage::delete('public/' . $pemain->kartu_keluarga);
                }

                $data['kartu_keluarga'] = $request->file('kartu_keluarga')->store('assets/pemain/' . $timId, 'public');
            }

            // UPDATE IJAZAH IF EXISTS
            if ($request->file('ijazah')) {
                $request->validate([
                    'ijazah' => 'required|mimes:jpeg,png,jpg,pdf|max:5120', // 5 MB (5120 kilobytes)
                ]);
                // UNLINK IJAZAH
                if ($pemain->ijazah && file_exists(storage_path('app/public/' . $pemain->ijazah))) {
                    Storage::delete('public/' . $pemain->ijazah);
                }

                $data['ijazah'] = $request->file('ijazah')->store('assets/pemain/' . $timId, 'public');
            }

            // UPDATE SURAT KETERANGAN IF EXISTS
            if ($request->file('surat_keterangan')) {
                $request->validate([
                    'surat_keterangan' => 'required|mimes:jpeg,png,jpg,pdf|max:5120', // 5 MB (5120 kilobytes)
                ]);
                // UNLINK SURAT KETERANGAN
                if ($pemain->surat_keterangan && file_exists(storage_path('app/public/' . $pemain->surat_keterangan))) {
                    Storage::delete('public/' . $pemain->surat_keterangan);
                }

                $data['surat_keterangan'] = $request->file('surat_keterangan')->store('assets/pemain/' . $timId, 'public');
            }

            // UPDATE PERJANJIAN AMATIR IF EXISTS
            if ($request->file('perjanjian_amatir')) {
                $request->validate([
                    'perjanjian_amatir' => 'required|mimes:jpeg,png,jpg,pdf|max:5120', // 5 MB (5120 kilobytes)
                ]);
                // UNLINK PERJANJIAN AMATIR
                if ($pemain->perjanjian_amatir && file_exists(storage_path('app/public/' . $pemain->perjanjian_amatir))) {
                    Storage::delete('public/' . $pemain->perjanjian_amatir);
                }

                $data['perjanjian_amatir'] = $request->file('perjanjian_amatir')->store('assets/pemain/' . $timId, 'public');
            }

            // UPDATE DATA TO DATABASE
            Pemain::findOrFail($id)->update($data);

            return redirect()->back()->with('success', 'Data berhasil diubah');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION DESTROY
    // ============================== //
    public function destroy($id)
    {
        // DELETE FOTO
        $pemain = Pemain::findOrFail($id);
        Storage::delete('public/' . $pemain->foto);

        // DELETE ALL FILE IF EXISTS
        $dataFile = ['file_id_card', 'akta_kelahiran', 'kartu_keluarga', 'ijazah', 'surat_keterangan', 'perjanjian_amatir'];
        foreach ($dataFile as $value) {
            if ($pemain->$value && file_exists(storage_path('app/public/' . $pemain->$value))) {
                Storage::delete('public/' . $pemain->$value);
            }
        }

        // DELETE DATA
        Pemain::destroy($id);

        return redirect()->back()->with('success', 'Data berhasil dihapus');
    }


    // ============================== //
    // FUNCTION SHOW (FOR FRONTEND)
    // ============================== //
    public function show($id)
    {
        try {
            $pemain = Pemain::findOrFail($id);

            return view('pemain.show', [
                'pemain' => $pemain
            ]);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // ============================== //
    // FUNCTION VALIDATION
    // ============================== //
    public function updatePemainJson(Request $request, $id)
    {
        try {
            // VALIDATE
            $request->validate([
                'nama_lengkap'    => 'required|string|max:255',
                'jenis_kelamin'   => 'required|string|max:255',
                'kota_lahir'      => 'required|string|max:255',
                'negara_lahir'    => 'required|string|max:255',
                'nama_punggung'   => 'required|string|max:255',
                'kaki_preferensi' => 'required|string|max:255',
                'tanggal_lahir'   => 'required|date',
                'posisi'          => 'required|string|max:255',
                'kebangsaan'      => 'required|string',
                'no_punggung'     => 'required|integer|max:255',
                'tinggi'          => 'required|integer|max:255',
                'berat'           => 'required|integer|max:255',
                'id_card'         => 'required|string|max:255',
                'age_groups'      => 'required',
                'tim_id'          => 'required',
            ]);

            // CHECK ID CARD IF EXISTS
            $idCard = Pemain::select('id_card')
                ->where('id', '!=', $id)
                ->where('id_card', $request->id_card)
                ->count();

            // VALIDATION ID CARD IF EXISTS ON DATABASE
            if ($idCard > 0) {
                $response = [
                    'status'    => 500,
                    'message'   => 'INTERNAL SERVER ERROR!',
                    'id'        => $id
                ];
                return response()->json($response);
            }


            $timId  = $request->tim_id;
            $data   = $request->all();
            $pemain = Pemain::findOrFail($id);

            $tahunLahir          = substr($data['tanggal_lahir'], 0, 4);
            $data['usia']        = abs(date('Y') - (int)$tahunLahir);
            $data['posisi_main'] = $data['posisi'];

            // VALIDASI JIKA ID CARD TIDAK DENGAN ID CARD YANG LAMA
            if ($pemain->id_card != $data['id_card']) {
                $request->validate([
                    'id_card' => 'required|string|max:255|unique:pemain',
                ]);
            }

            // UPDATE FOTO IF EXISTS
            if ($request->file('foto')) {
                $request->validate([
                    'foto' => 'required|image|mimes:jpeg,png,jpg|max:5120', // 5 MB (5120 kilobytes)
                ]);
                // UNLINK FOTO
                if ($pemain->foto && file_exists(storage_path('app/public/' . $pemain->foto))) {
                    Storage::delete('public/' . $pemain->foto);
                }

                $data['foto'] = $request->file('foto')->store('assets/pemain/' . $timId, 'public');
            }

            // UPDATE FILE ID CARD IF EXISTS
            if ($request->file('file_id_card')) {
                $request->validate([
                    'file_id_card' => 'required|mimes:pdf|max:5120', // 5 MB (5120 kilobytes)
                ]);
                // UNLINK FILE ID CARD
                if ($pemain->file_id_card && file_exists(storage_path('app/public/' . $pemain->file_id_card))) {
                    Storage::delete('public/' . $pemain->file_id_card);
                }

                $data['file_id_card'] = $request->file('file_id_card')->store('assets/pemain/' . $timId, 'public');
            }


            // UPDATE AKTA KELAHIRAN IF EXISTS
            if ($request->file('akta_kelahiran')) {
                $request->validate([
                    'akta_kelahiran' => 'required|mimes:pdf|max:5120', // 5 MB (5120 kilobytes)
                ]);
                // UNLINK AKTA KELAHIRAN
                if ($pemain->akta_kelahiran && file_exists(storage_path('app/public/' . $pemain->akta_kelahiran))) {
                    Storage::delete('public/' . $pemain->akta_kelahiran);
                }

                $data['akta_kelahiran'] = $request->file('akta_kelahiran')->store('assets/pemain/' . $timId, 'public');
            }

            // UPDATE KARTU KELUARGA IF EXISTS
            if ($request->file('kartu_keluarga')) {
                $request->validate([
                    'kartu_keluarga' => 'required|mimes:pdf|max:5120', // 5 MB (5120 kilobytes)
                ]);
                // UNLINK KARTU KELUARGA
                if ($pemain->kartu_keluarga && file_exists(storage_path('app/public/' . $pemain->kartu_keluarga))) {
                    Storage::delete('public/' . $pemain->kartu_keluarga);
                }

                $data['kartu_keluarga'] = $request->file('kartu_keluarga')->store('assets/pemain/' . $timId, 'public');
            }

            // UPDATE IJAZAH IF EXISTS
            if ($request->file('ijazah')) {
                $request->validate([
                    'ijazah' => 'required|mimes:pdf|max:5120', // 5 MB (5120 kilobytes)
                ]);
                // UNLINK IJAZAH
                if ($pemain->ijazah && file_exists(storage_path('app/public/' . $pemain->ijazah))) {
                    Storage::delete('public/' . $pemain->ijazah);
                }

                $data['ijazah'] = $request->file('ijazah')->store('assets/pemain/' . $timId, 'public');
            }

            // UPDATE SURAT KETERANGAN IF EXISTS
            if ($request->file('surat_keterangan')) {
                $request->validate([
                    'surat_keterangan' => 'required|mimes:pdf|max:5120', // 5 MB (5120 kilobytes)
                ]);
                // UNLINK SURAT KETERANGAN
                if ($pemain->surat_keterangan && file_exists(storage_path('app/public/' . $pemain->surat_keterangan))) {
                    Storage::delete('public/' . $pemain->surat_keterangan);
                }

                $data['surat_keterangan'] = $request->file('surat_keterangan')->store('assets/pemain/' . $timId, 'public');
            }

            // UPDATE PERJANJIAN AMATIR IF EXISTS
            if ($request->file('perjanjian_amatir')) {
                $request->validate([
                    'perjanjian_amatir' => 'required|mimes:pdf|max:5120', // 5 MB (5120 kilobytes)
                ]);
                // UNLINK PERJANJIAN AMATIR
                if ($pemain->perjanjian_amatir && file_exists(storage_path('app/public/' . $pemain->perjanjian_amatir))) {
                    Storage::delete('public/' . $pemain->perjanjian_amatir);
                }

                $data['perjanjian_amatir'] = $request->file('perjanjian_amatir')->store('assets/pemain/' . $timId, 'public');
            }

            // UPDATE DATA TO DATABASE
            Pemain::findOrFail($id)->update($data);
            $response = [
                'status'    => 200,
                'message'   => "Data updated!",
            ];
            return response()->json($response);
        } catch (Exception $e) {
            $response = [
                'status'    => 500,
                'message'   => $e->getMessage(),
                'id'        => $id,
                'data'      => $request->all()
            ];
            return response()->json($response);
        }
    }
    /**=============================API============================ */

    // ============================== //
    // FUNCTION GET PEMAIN
    // ============================== //
    public function getPemain(Request $request)
    {
        try {
            $data = Pemain::getEligiblePlayers($request->age_group, $request->tim_id);
            $html = $this->helper->createRadioPemain($data);
            $response = [
                'status'    => 200,
                'message'   => "Data Found.",
                'html'      => $html,
                'count'     => $data->count(),
            ];

            return response()->json($response);
        } catch (Exception $e) {
            $response = [
                'status'    => 500,
                'message'   => $e->getMessage(),
            ];
            return response()->json($response);
        }
    }

    // ============================== //
    // FUNCTION GET PEMAIN
    // ============================== //
    public function getPemainEvent(Request $request)
    {
        try {
            $pemainEvent = null;
            if ($request->match_id) {
                $pemainEvent = MatchEvents::find($request->match_id);
            }

            // Ambil data squad berdasarkan tim_id dan pertandingan_id
            $squadData = Squad::where('tim_id', $request->tim_id)
                ->where('pertandingan_id', $request->pertandingan_id)
                ->first();

            // Jika squadData ditemukan, decode JSON untuk mendapatkan pemain_id
            $pemainIds = [];
            if ($squadData) {
                $squad = json_decode($squadData->squad, true); // Decode JSON
                $pemainIds = collect($squad)->pluck('pemain_id')->toArray(); // Ambil pemain_id
            }

            // Ambil data pemain berdasarkan pemain_id
            $data = Pemain::select('id', 'nama_lengkap', 'nama_punggung', 'no_punggung')
                ->whereIn('id', $pemainIds) // Filter pemain berdasarkan pemain_id
                ->get();
            $html = $this->helper->createSelectPemain($data, $pemainEvent);
            $response = [
                'status'    => 200,
                'message'   => "Data Found.",
                'html'      => $html,
            ];

            return response()->json($response);
        } catch (Exception $e) {
            $response = [
                'status'    => 500,
                'message'   => $e->getMessage(),
            ];
            return response()->json($response);
        }
    }

    // ============================== //
    // FUNCTION GET PEMAIN DETAIL
    // ============================== //
    public function pemainDetailData(Request $request)
    {
        try {
            $data = Pemain::getPemainDetail($request->id);
            $response = [
                'status'    => 200,
                'message'   => "Data Found.",
                'data'      => $data,
                'count'     => $data->count(),
            ];

            return response()->json($response);
        } catch (Exception $e) {
            $response = [
                'status'    => 500,
                'message'   => $e->getMessage(),
            ];
            return response()->json($response);
        }
    }
}
