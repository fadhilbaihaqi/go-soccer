<?php

namespace App\Http\Controllers;

use App\Models\JenisTurnamen;
use App\Models\MatchDetails;
use App\Models\MatchEvents;
use App\Models\Pendaftaran;
use App\Models\Pertandingan;
use App\Models\Squad;
use App\Models\Tim;
use App\Models\Turnamen;
use App\Models\TransactionManual;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TurnamenController extends Controller
{
    // ============================== //
    // FUNCTION INDEX
    // ============================== //
    public function index()
    {
        try {
            if (Auth::user()->role_id == 2) {
                $turnamen = Turnamen::with('jenisTurnamen')
                    ->where('user_id', Auth::user()->id)
                    ->orderBy('created_at', 'desc')
                    ->get();
            } else {
                $turnamen = Turnamen::with('jenisTurnamen')
                    ->orderBy('created_at', 'desc')
                    ->get();
            }

            $jenisTurnamen = JenisTurnamen::get();

            return view('backend.turnamen.index', [
                'turnamen'      => $turnamen,
                'jenisTurnamen' => $jenisTurnamen,
                'title'         => 'Turnamen'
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
            return view('turnamen.create');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION STORE
    // ============================== //
    public function store(Request $request)
    {
        // VALIDATION
        $rules = [
            'nama_turnamen'     => 'required',
            'tanggal_mulai'     => 'required',
            'tanggal_selesai'   => 'required',
            'jenis_turnamen_id' => 'required',
            'biaya'             => 'required',
            'prize_pool'        => 'required',
            'jumlah_tim'        => 'required',
            'contact_1'         => 'required',
            'age_groups'        => 'required',
        ];

        if ($request->deskripsi) {
            $rules['deskripsi'] = 'required';
        }
        if ($request->is_round32) {
            $rules['is_round32'] = 'required';
        }
        if ($request->is_round16) {
            $rules['is_round16'] = 'required';
        }
        if ($request->is_round8) {
            $rules['is_round8'] = 'required';
        }
        if ($request->bronze_match) {
            $rules['bronze_match'] = 'required';
        }
        if ($request->contact_2) {
            $rules['contact_2'] = 'required';
        }
        $request->validate($rules);
        $data                   = $request->all();
        $data['is_round32']     = $request->is_round32 ? true : false;
        $data['is_round16']     = $request->is_round16 ? true : false;
        $data['is_round8']      = $request->is_round8 ? true : false;
        $data['bronze_match']   = $request->bronze_match ? true : false;
        try {
            $data['encrypt'] = $this->helper->generateSlug();
            $data['user_id'] = Auth::id();

            // MAKE DIRECTORY
            if ($request->file('foto')) {
                Storage::makeDirectory('public/assets/turnamen/' . $data['encrypt'] . '/');
                $data['foto'] = $request->file('foto')->store('assets/turnamen/' . $data['encrypt'] . '/', 'public');
            }

            // JIKA ADA QRIS FOTO
            if ($request->file('qris_foto')) {
                $data['qris_foto'] = $request->file('qris_foto')->store('assets/turnamen/' . $data['encrypt'] . '/', 'public');
            }
            if ($request->file('regulasi')) {
                $data['regulasi'] = $request->file('regulasi')->store('assets/turnamen/' . $data['encrypt'] . '/', 'public');
            }

            // INSERT DATA TURNAMEN
            Turnamen::create($data);

            return redirect()->route('turnamen.index')->with('success', 'Data berhasil ditambahkan');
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
            $turnamen = Turnamen::findOrFail($id);
            return view('turnamen.edit', [
                'turnamen' => $turnamen
            ]);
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
            // VALIDATION
            $rules = [
                'nama_turnamen'     => 'required',
                'tanggal_mulai'     => 'required',
                'tanggal_selesai'   => 'required',
                'jenis_turnamen_id' => 'required',
                'biaya'             => 'required',
                'prize_pool'        => 'required',
                'jumlah_tim'        => 'required',
                'contact_1'         => 'required',
                'age_groups'        => 'required',
            ];


            if ($request->deskripsi) {
                $rules['deskripsi'] = 'required';
            }
            if ($request->is_round32) {
                $rules['is_round32'] = 'required';
            }
            if ($request->is_round16) {
                $rules['is_round16'] = 'required';
            }
            if ($request->is_round8) {
                $rules['is_round8'] = 'required';
            }
            if ($request->semi_final) {
                $rules['is_round8'] = 'required';
            }
            if ($request->bronze_match) {
                $rules['bronze_match'] = 'required';
            }
            if ($request->final) {
                $rules['final'] = 'required';
            }
            if ($request->contact_2) {
                $rules['contact_2'] = 'required';
            }
            $request->validate($rules);
            $data                   = $request->all();
            $data['is_round32']     = $request->is_round32 ? true : false;
            $data['is_round16']     = $request->is_round16 ? true : false;
            $data['is_round8']      = $request->is_round8 ? true : false;
            $data['bronze_match']   = $request->bronze_match ? true : false;
            $turnamen = Turnamen::findOrFail($id);
            // CHECK IF FILE EXISTS Foto
            if ($turnamen->encrypt == null) {
                $data['encrypt']  = $this->helper->generateSlug();
            }

            if ($request->file('foto')) {
                if ($turnamen->foto && file_exists(storage_path('app/public/' . $turnamen->foto))) {
                    Storage::delete('public/' . $turnamen->foto);
                }

                $directory = 'assets/turnamen/' . ($turnamen->encrypt ?: $data['encrypt']);
                if (!Storage::exists($directory)) {
                    Storage::makeDirectory($directory);
                }
                $data['foto'] = $request->file('foto')->store('assets/turnamen/' . (($turnamen->encrypt == null) ? $data['encrypt'] : $turnamen->encrypt), 'public');
            }

            // JIKA FILE QRIS FOTO DI EDIT
            if ($request->file('qris_foto')) {
                if ($turnamen->qris_foto && file_exists(storage_path('app/public/' . $turnamen->qris_foto))) {
                    Storage::delete('public/' . $turnamen->qris_foto);
                }
                $data['qris_foto'] = $request->file('qris_foto')->store('assets/turnamen/' . $turnamen->encrypt, 'public');
            }
            if ($request->file('regulasi')) {
                if ($turnamen->regulasi && file_exists(storage_path('app/public/' . $turnamen->regulasi))) {
                    Storage::delete('public/' . $turnamen->regulasi);
                }
                $data['regulasi'] = $request->file('regulasi')->store('assets/turnamen/' . $turnamen->encrypt, 'public');
            }


            // UPDATE DATA TURNAMEN
            $turnamen->update($data);

            return back()->with('success', 'Data berhasil diubah');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION DESTROY
    // ============================== //
    public function destroy($id)
    {
        try {
            $turnamen = Turnamen::findOrFail($id);

            if ($turnamen->foto && file_exists(storage_path('app/public/' . $turnamen->foto))) {
                Storage::delete('public/' . $turnamen->foto);
            }

            if ($turnamen->qris_foto && file_exists(storage_path('app/public/' . $turnamen->qris_foto))) {
                Storage::delete('public/' . $turnamen->qris_foto);
            }
            if ($turnamen->regulasi && file_exists(storage_path('app/public/' . $turnamen->regulasi))) {
                Storage::delete('public/' . $turnamen->regulasi);
            }

            // DELETE DATA TURNAMEN
            $turnamen->delete();

            return redirect()->route('turnamen.index')->with('success', 'Data berhasil dihapus');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // ============================== //
    // FUNCTION PUBLISH
    // ============================== //
    public function publish($id)
    {
        try {
            $turnamen = Turnamen::findOrFail($id);
            $data = [
                'publish' => $turnamen->publish == 0 ? 1 : 0
            ];

            // UPDATE DATA TURNAMEN
            $turnamen->update($data);

            return redirect()->route('turnamen.index')->with('success', 'Publikasi berhasil diubah');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }




    /**======================== START FRONTEND FUNCTION ============================================ */
    // ============================== //
    // FUNCTION INDEX FRONT
    // ============================== //
    public function indexFront()
    {
        try {
            $currentDate = date('Y-m-d');
            $search      = request('nama_turnamen') ?? null;
            $turnamen = [
                'open' => Turnamen::getTurnamen($currentDate, 'open', $search),
                'going' => Turnamen::getTurnamen($currentDate, 'going', $search),
                'close' => Turnamen::getTurnamen($currentDate, null, $search)
            ];
            $title = 'Daftar Turnamen';
            return view('turnamen.index', compact('turnamen', 'title'));
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION TURNAMEN GOING FRONT
    // ============================== //
    public function turnamenGoingFront($id)
    {
        try {
            $turnamen = Turnamen::getDetailTurnamen($id);
            // JIKA KONDISI PENDAFTAR SUDAH PENUH ATAU JIKA TANGGAL HARI INI SUDAH LEBIH DARI SAMA DENGAN TANGGAL MULAI
            if ($turnamen->pendaftar->count() == $turnamen->jumlah_tim || date('Y-m-d') >= $turnamen->tanggal_mulai) {

                // PERTANDINGAN TERAKHIR DATA
                $pertandinganTerakhir = Turnamen::getPertandinganByTurnamenId($id, true);

                // LIST PERTANDINGAN BY TURNAMEN ID
                $listPertandingan = Turnamen::getPertandinganByTurnamenId($id);

                // if ($turnamen->jenis_turnamen_id === 3) {
                //     $klasemen = DB::table('views_point_grup')->where('turnamen_id', $id)
                //         ->leftJoin('tim', 'views_point_grup.tim_id', '=', 'tim.id')
                //         ->select('views_point_grup.*', 'tim.nama_tim', 'tim.logo')
                //         ->orderBy('point', 'desc')->get();
                //     dd($klasemen);
                // } else {
                $klasemen = DB::table('views_point')->where('turnamen_id', $id)
                    ->leftJoin('tim', 'views_point.tim_id', '=', 'tim.id')
                    ->select('views_point.*', 'tim.nama_tim', 'tim.logo')
                    ->orderBy('point', 'desc')->get();
                // }


                return view('turnamen.turnamen_going', [
                    'title'                => 'Turnamen Berlangsung',
                    'turnamen'             => $turnamen,
                    'listPertandingan'     => $listPertandingan,
                    'pertandinganTerakhir' => $pertandinganTerakhir,
                    'klasemen'             => $klasemen
                ]);
            } else {
                return $this->turnamenDetailFront($turnamen, $id);
            }
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION TURNAMEN GOING FRONT
    // ============================== //
    public function turnamenGoingFrontDetail($id)
    {
        try {
            $pertandingan = Pertandingan::matchDetails($id);
            $squadJson    = Squad::with(['tim'])->where('pertandingan_id', $id)->get();
            $squad        = $this->helper->getSquadByTim($squadJson);
            $matchDetail  = MatchDetails::where('pertandingan_id', $pertandingan->id)->first();
            $event        = MatchEvents::with(['pemain'])->where('match_detail_id', $matchDetail->id)->orderByRaw('CAST(waktu AS UNSIGNED) ASC')->get();

            return view('turnamen.turnamen_going_detail', [
                'title'        => $pertandingan->tuanRumah->nama_tim . " VS " . $pertandingan->timTamu->nama_tim,
                'pertandingan' => $pertandingan,
                'squad'        => $squad,
                'event'        => $event
            ]);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION TURNAMEN DETAIL FRONT
    // ============================== //
    public function turnamenDetailFront($turnamen, $id)
    {
        try {
            $ifExist        = $this->ifExist($id);
            $tipePembayaran = Turnamen::find($id)->tipe_pembayaran;

            $buktiTransfer = [];
            if ($tipePembayaran == 'manual' && session('user') != null) {
                $buktiTransfer = TransactionManual::where('turnamen_id', $id)->where('tim_id', session('user')->tim_id)
                    ->select('foto', 'status', 'reason')->get()->first();
            }

            return view('turnamen.detail', [
                'turnamen'      => $turnamen,
                'ifExist'       => $ifExist,
                'buktiTransfer' => $buktiTransfer,
            ]);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION TURNAMEN DAFTAR
    // ============================== //
    public function turnamenDaftar($id)
    {
        try {

            if (session('user') == null) {
                return redirect()->route('login')->with('error', 'Anda harus login terlebih dahulu, untuk mendaftar turnamen!');
            }

            if (!$this->ifExist($id)) return redirect()->route('turnamen.indexFront')->with('Error', 'Anda sudah terdaftar!');
            $turnamen = Turnamen::with('jenisTurnamen')->find($id);
            $user = Tim::where('user_id', auth()->user()->id)->first();
            return view('turnamen.checkout', [
                'turnamen' => $turnamen,
                'user' => $user,
            ]);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION TURNAMEN BAYAR
    // ============================== //
    public function turnamenBayar($id, Request $request)
    {
        try {
            if (session('user') == null) {
                return redirect()->route('login')->with('error', 'Anda harus login terlebih dahulu, untuk mendaftar turnamen!');
            }

            if (!$this->ifExist($id)) {
                return redirect()->route('turnamen.indexFront')->with('error', 'Anda sudah terdaftar!');
            }

            $turnamen = Turnamen::find($id);

            // Ambil age_groups dari query string
            $ageGroup = $request->query('age_groups');

            if (!$ageGroup) {
                return redirect()->route('turnamen.indexFront')->with('error', 'Kategori umur harus dipilih!');
            }

            // INSERT DATA PENDAFTARAN TURNAMEN
            Pendaftaran::create([
                'turnamen_id' => $id,
                'tim_id'      => session('user')->tim_id,
                'user_id'     => session('user')->id,
                'age_groups'  => $ageGroup,
            ]);

            // INSERT DATA TRANSAKSI MANUAL
            TransactionManual::create([
                'turnamen_id' => $id,
                'tim_id'      => session('user')->tim_id,
                'nominal'     => $turnamen->biaya,
                'status'      => false
            ]);

            return view('turnamen.bayar_end', [
                'id'       => $id,
                'title'    => 'Konfirmasi Pembayaran',
                'turnamen' => $turnamen,

            ]);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }



    // ====================================== //
    // FUNCTION TURNAMEN BAYAR END (FOR VIEW)
    // ====================================== //
    public function turnamenBayarEnd($id)
    {
        try {
            $turnamen = Turnamen::find($id);

            return view('turnamen.bayar_end', [
                'id'        => $id,
                'title'     => 'Konfirmasi Pembayaran',
                'turnamen'  => $turnamen,
            ]);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ================================== //
    // FUNCTION TURNAMEN BAYAR END STORE
    // ================================== //
    public function turnamenBayarEndStore(Request $request, $id)
    {
        try {
            $turnamen = Turnamen::find($id);

            $data['foto'] = $request->file('foto')->store('assets/turnamen/' . $turnamen->encrypt, 'public');

            // JIKA TIPE PEMBAYARAN MANUAL
            if ($turnamen->tipe_pembayaran === 'manual') {
                // UPDATE DATA TRANSAKSI MANUAL
                TransactionManual::where('turnamen_id', $id)->where('tim_id', session('user')->tim_id)->update($data);
            }

            return redirect()->route('turnamen.going_front', ['id' => $id])->with('success', 'Bukti transfer berhasil diupload');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION TURNAMEN BATAL
    // ============================== //
    public function turnamenBatal($id, Request $request)
    {
        try {
            $timId    = $request->tim_id ?? session('user')->tim_id;
            $turnamen = Turnamen::find($id);

            // CEK TYPE PEMBAYARAN
            if ($turnamen->tipe_pembayaran == 'manual') {
                $fotoTrf = TransactionManual::where('turnamen_id', $id)
                    ->where('tim_id', $timId)
                    ->select('foto')
                    ->first();

                if ($fotoTrf && $fotoTrf->foto) {
                    $fotoPath = storage_path('app/public/' . $fotoTrf->foto);

                    // CEK FILE FOTO EXIST DI STORAGE FOLDER ATAU TIDAK
                    if (file_exists($fotoPath)) {
                        Storage::delete('public/' . $fotoTrf->foto);
                    }
                }

                // JIKA DI BATALKAN OLEH USER ITU SENDIRI
                if (!isset($request->tim_id)) {
                    // DELETE DATA TRANSAKSI MANUAL
                    TransactionManual::where('turnamen_id', $id)->where('tim_id', $timId)->delete();
                } else {
                    // UPDATE TRANSAKSI MANUAL
                    $update = [
                        'foto'   => null,
                        'reason' => $request->reason ?? "Bukti Transfer tidak valid",
                    ];

                    TransactionManual::where('turnamen_id', $id)->where('tim_id', $timId)->update($update);
                }
            }

            // JIKA DI BATALKAN OLEH USER ITU SENDIRI
            if (!isset($request->tim_id)) {
                // DELETE DATA PENDAFTARAN
                Pendaftaran::where('turnamen_id', $id)
                    ->where('tim_id', $timId)
                    ->where('pembayaran', false)
                    ->delete();
            }

            $route = auth()->user()->role_id !== 3 ? route('turnamen.detail', ['id' => $id]) : route('turnamen.indexFront');
            return redirect()->to($route)->with('success', 'Pendaftaran berhasil dibatalkan');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // ============================= //
    // FUNCTION TURNAMEN VALID
    // ============================= //
    public function turnamenValid($id, Request $request)
    {
        $turnamen = Turnamen::find($id);

        // CEK TYPE PEMBAYARAN
        if ($turnamen->tipe_pembayaran == 'manual') {
            // UPDATE DATA TRANSAKSI MANUAL
            TransactionManual::where('turnamen_id', $id)->where('tim_id', $request->tim_id)->update(['status' => true]);
        }

        // UPDATE PEMBAYARAN PADA TABEL PENDAFTARAN
        Pendaftaran::where('turnamen_id', $id)->where('tim_id', $request->tim_id)->update(['pembayaran' => true]);

        return redirect()->to(route('turnamen.detail', ['id' => $id]))->with('success', 'Pendaftaran berhasil divalidasi');
    }


    // ============================== //
    // FUNCTION IF EXIST
    // ============================== //
    public function ifExist($id)
    {
        $ifExist = Pendaftaran::where('turnamen_id', $id)->where('user_id', session('user')->id ?? null)->where('pembayaran', 1)->count();
        return $ifExist > 0 ? false : true;
    }

    /**======================== END FRONTEND FUNCTION ============================================ */
}
