<?php

namespace App\Http\Controllers;

use App\Models\MatchDetails;
use App\Models\MatchEvents;
use App\Models\Squad;
use App\Models\Pertandingan;
use App\Models\Turnamen;
use Illuminate\Http\Request;
use Exception;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class PertandinganController extends Controller
{


    // ============================== //
    // FUNCTION INDEX
    // ============================== //
    public function index()
    {
        try {
            $turnamen = Turnamen::with('jenisTurnamen')->paginate(10);
            // $pertandingan = Pertandingan::paginate(10);

            return view('backend.pertandingan.index', [
                // 'pertandingan' => $pertandingan,
                'turnamen' => $turnamen,
                'title' => 'Kelola Pertandingan',
            ]);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION BAGAN
    // ============================== //
    public function bagan($id)
    {
        try {
            $turnamen = Turnamen::getFullDetailTurnamen($id);

            return view('backend.pertandingan.component.fase.iframe.stage', [
                'turnamen' => $turnamen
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
            return view('pertandingan.create');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION DETAIL
    // ============================== //
    public function detail($id)
    {
        try {
            $turnamen  = Turnamen::getFullDetailTurnamen($id);
            $encrypt   = $turnamen->encrypt;
            $directory = storage_path('app/public/assets/turnamen/' . $encrypt . '/');

            foreach ($turnamen->pertandingan as $pertandingan) {
                $pdf            = null;
                $idPertandingan = $pertandingan->id;
                if (file_exists($directory . 'match-result-' . $idPertandingan . '.pdf')) {
                    $pdf = 'assets/turnamen/' . $encrypt . '/match-result-' . $idPertandingan . '.pdf';;
                }

                // Menambahkan properti 'pdf' ke item saat ini
                $pertandingan->pdf = $pdf;
            }

            $view = ($turnamen->jenis_turnamen_id == 1 || $turnamen->jenis_turnamen_id == 2) ? 'backend.pertandingan.detail' : 'backend.pertandingan.fase';
            return view($view, [
                'turnamen' => $turnamen,
                'title'    => 'Kelola Turnamen',
            ]);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION STORE
    // ============================== //
    public function store(Request $request, $id)
    {
        try {
            // VALIDATION
            $rules = [
                'tim_tuan_rumah_id' => 'required',
                'tim_tamu_id'       => 'required',
                'tanggal'           => 'required',
                'waktu'             => 'required',
                'stadion'           => 'required',
                'round'             => 'required',
            ];

            // FIND TURNAMEN
            $turnamen = Turnamen::find($id);

            $dataPertandingan                      = $request->validate($rules);
            $dataPertandingan['turnamen_id']       = $turnamen->id;
            $dataPertandingan['jenis_turnamen_id'] = $turnamen->jenis_turnamen_id;

            // CREATE DATA PERTANDINGAN TO DATABASE
            $pertandingan = Pertandingan::create($dataPertandingan);

            $rules = [];
            if ($request->wasit) {
                $rules['wasit'] = 'required';
            }
            if ($request->assisten_wasit_1) {
                $rules['assisten_wasit_1'] = 'required';
            }
            if ($request->assisten_wasit_2) {
                $rules['assisten_wasit_2'] = 'required';
            }
            if ($request->wasit_cadangan) {
                $rules['wasit_cadangan'] = 'required';
            }
            if ($request->match_commisioner) {
                $rules['match_commisioner'] = 'required';
            }
            if ($request->general_coordinator) {
                $rules['general_coordinator'] = 'required';
            }
            if ($request->media_officer) {
                $rules['media_officer'] = 'required';
            }
            if ($request->penilai_wasit) {
                $rules['penilai_wasit'] = 'required';
            }


            $dataDetails = $request->validate($rules);
            $dataDetails['pertandingan_id'] = $pertandingan->id;

            MatchDetails::create($dataDetails);

            return back()->with('success', 'Data berhasil ditambahkan');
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
            $pertandingan = Pertandingan::findOrFail($id);
            return view('pertandingan.edit', [
                'pertandingan' => $pertandingan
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
            $rules = [
                'tim_tuan_rumah_id' => 'required',
                'tim_tamu_id'       => 'required',
                'tanggal'           => 'required',
                'waktu'             => 'required',
                'stadion'           => 'required',
                'round'             => 'required',
            ];

            $dataPertandingan = $request->validate($rules);

            $update = Pertandingan::findOrFail($id);
            $update->update($dataPertandingan);
            $rules = [];
            if ($request->wasit) {
                $rules['wasit'] = 'required';
            }
            if ($request->assisten_wasit_1) {
                $rules['assisten_wasit_1'] = 'required';
            }
            if ($request->assisten_wasit_2) {
                $rules['assisten_wasit_2'] = 'required';
            }
            if ($request->wasit_cadangan) {
                $rules['wasit_cadangan'] = 'required';
            }
            if ($request->match_commisioner) {
                $rules['match_commisioner'] = 'required';
            }
            if ($request->general_coordinator) {
                $rules['general_coordinator'] = 'required';
            }
            if ($request->media_officer) {
                $rules['media_officer'] = 'required';
            }
            if ($request->penilai_wasit) {
                $rules['penilai_wasit'] = 'required';
            }

            $dataDetails = $request->validate($rules);
            MatchDetails::where('pertandingan_id', $id)->update($dataDetails);
            return redirect()->route('turnamen.detail', $update->turnamen_id)->with('success', 'Data berhasil diubah');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    // ============================== //
    // FUNCTION UPDATE SKOR
    // ============================== //
    public function updateSkor(Request $request, $id)
    {
        try {
            $rules = [
                'skor_tuan_rumah'   => 'required',
                'skor_tamu'         => 'required',
            ];
            $dataPertandingan = $request->validate($rules);
            $update = Pertandingan::findOrFail($id);
            $update->update($dataPertandingan);

            return back()->with('success', 'Data berhasil diubah');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    // ============================== //
    // FUNCTION UPDATE HASIL
    // ============================== //
    public function updateResult(Request $request, $id)
    {
        try {
            $rules = [
                'skor_tuan_rumah' => 'required',
                'skor_tamu'       => 'required',
            ];

            $dataPertandingan           = $request->validate($rules);
            $dataPertandingan['result'] = $this->helper->matchResult($dataPertandingan);

            $update = Pertandingan::findOrFail($id);
            $update->update($dataPertandingan);
            $pertandingan = Pertandingan::find($id);

            $pertandingan = Pertandingan::with(['turnamen', 'tuanRumah', 'timTamu', 'matchDetail'])->find($id);
            $matchDetail  = MatchDetails::where('pertandingan_id', $pertandingan->id)->first();
            $event        = MatchEvents::with(['pemain'])->where('match_detail_id', $matchDetail->id)->orderBy('waktu')->get();
            $squadJson    = Squad::with(['tim'])->where('pertandingan_id', $id)->get();
            $squad        = $this->helper->getSquadByTim($squadJson);

            // GET ENCRYP TURNAMEN
            $turnamen = Turnamen::select('encrypt', 'nama_turnamen', 'foto')->where('id', $pertandingan->turnamen_id)->first();

            $data = [
                "logo_turnamen"           => "https://socceracademia.id/storage/" . $turnamen->foto,
                'nama_turnamen'           => $turnamen->nama_turnamen,
                'pertandingan'            => [
                    'tuan_rumah_id'       => $pertandingan->tuanRumah->id,
                    'tuan_rumah'          => $pertandingan->tuanRumah->nama_tim,
                    'pelatih_tuan_rumah'  => $pertandingan->tuanRumah->pelatih,
                    'tim_tamu_id'         => $pertandingan->timTamu->id,
                    'tim_tamu'            => $pertandingan->timTamu->nama_tim,
                    'pelatih_tim_tamu'    => $pertandingan->timTamu->pelatih,
                    'skor_tuan_rumah'     => $pertandingan->skor_tuan_rumah,
                    'skor_tamu'           => $pertandingan->skor_tamu,
                    'stadion'             => $pertandingan->stadion,
                    'waktu'               => $pertandingan->tanggal . ' ' . date("H:i", strtotime($pertandingan->waktu)),
                    'cuaca'               => $matchDetail->cuaca,
                    'penonton'            => $matchDetail->penonton,
                    'wasit'               => $matchDetail->wasit,
                    'asisten_wasit_1'     => $matchDetail->assisten_wasit_1,
                    'asisten_wasit_2'     => $matchDetail->assisten_wasit_2,
                    'wasit_cadangan'      => $matchDetail->wasit_cadangan,
                    'penilai_wasit'       => $matchDetail->penilai_wasit,
                    'match_commisioner'   => $matchDetail->match_commisioner,
                    'general_coordinator' => $matchDetail->general_coordinator,
                    'media_officer'       => $matchDetail->media_officer,
                    'jersey'              => $matchDetail->jersey_home . '-' . $matchDetail->jersey_away,
                    'jersey_home'         => $matchDetail->jersey_home,
                    'jersey_away'         => $matchDetail->jersey_away,
                ],
                'date'                    => $pertandingan->tanggal,
                'squad_tuan_rumah'        => $squad[0],
                'squad_tamu'              => $squad[1],
                'event'                   => $event
            ];

            $directory = Storage::disk('public')->path('assets/turnamen/' . $turnamen->encrypt . '/');

            // GENERATE PDF
            $pdf = PDF::loadView('match_result_pdf', ["data" => $data]);
            $pdf->setPaper('a4', 'portrait');
            $namefile =  'match-result-' . $id . '.pdf';
            $pdf->save($directory . $namefile);

            return redirect()->route('turnamen.detail', ['id' => $pertandingan->turnamen_id])->with('success', 'Pertandingan diselesaikan');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // ============================== //
    // FUNCTION UPDATE
    // ============================== //
    public function updateDetail(Request $request, $id)
    {
        try {
            $rules = [
                'wasit'                     => 'required',
                'jersey_home'               => 'required',
                'jersey_away'               => 'required',
            ];
            if ($request->assisten_wasit_1) {
                $rules['assisten_wasit_1'] = 'required';
            }
            if ($request->assisten_wasit_2) {
                $rules['assisten_wasit_2'] = 'required';
            }
            if ($request->wasit_cadangan) {
                $rules['wasit_cadangan'] = 'required';
            }
            if ($request->match_commisioner) {
                $rules['match_commisioner'] = 'required';
            }
            if ($request->general_coordinator) {
                $rules['general_coordinator'] = 'required';
            }
            if ($request->media_officer) {
                $rules['media_officer'] = 'required';
            }
            if ($request->penilai_wasit) {
                $rules['penilai_wasit'] = 'required';
            }
            if ($request->cuaca) {
                $rules['cuaca'] = 'required';
            }
            if ($request->penonton) {
                $rules['penonton'] = 'required';
            }
            if ($request->suhu) {
                $rules['suhu'] = 'required';
            }
            if ($request->first_half) {
                $rules['first_half'] = 'required';
            }

            if ($request->second_half) {
                $rules['second_half'] = 'required';
            }

            $dataDetails = $request->validate($rules);
            MatchDetails::where('pertandingan_id', $id)->update($dataDetails);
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
            $pertandingan = Pertandingan::findOrFail($id);
            $pertandingan->delete();
            return back()->with('success', 'Data berhasil dihapus');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
