<?php

namespace App\Http\Controllers;

use App\Events\PublishEvent;
use App\Models\MatchDetails;
use Illuminate\Http\Request;
use Exception;
use App\Models\MatchEvents;
use App\Models\Pemain;
use App\Models\Pertandingan;



class MatchEventsController extends Controller
{


    // ============================== //
    // FUNCTION INDEX
    // ============================== //
    public function index()
    {
        try {
            $matchEvents = MatchEvents::paginate(10);

            return view('backend.match_events.index', [
                'title'        => 'Match Events',
                'match_events' => $matchEvents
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
            return view('match_events.create');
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
            $request->validate([
                'pertandingan_id' => 'required',
                'tim_id'          => 'required',
                'pemain_id'       => 'required',
                'waktu'           => 'required',
                'peristiwa'       => 'required'
            ]);
            $match = MatchDetails::where('pertandingan_id', $request->pertandingan_id)->first();
            $data  = $request->all();
            $data['match_detail_id'] = $match->id;
            
            $pertandingan = Pertandingan::select('id', 'tim_tuan_rumah_id', 'tim_tamu_id', 'skor_tuan_rumah', 'skor_tamu')->where('id', $data['pertandingan_id'])->first();
            $data['pemain'] = Pemain::select('id', 'nama_punggung', 'nama_lengkap', 'no_punggung')->find($data['pemain_id']);
            if ($data['peristiwa'] == 'GOL') {
                $data['skor'] = $this->updateSkor($data, $pertandingan);
            }
            // push to front
            $this->helper->publishEvent($data, $pertandingan);
            unset($data['pertandingan_id']);
            unset($data['pemain']);
            unset($data['skor']);
    
            // CREATE DATA MATCH EVENTS TO DATABASE
            MatchEvents::create($data);
            return back()->with('success', 'Data berhasil disimpan');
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
            $matchEvents = MatchEvents::find($id);

            return view('match_events.edit', [
                'match_events' => $matchEvents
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
            $request->validate([
                'march_detail_id' => 'required',
                'tim_id'          => 'required',
                'pemain_id'       => 'required',
                'waktu'           => 'required',
                'peristiwa'       => 'required'
            ]);

            $data        = $request->all();
            $matchEvents = MatchEvents::find($id);

            // UPDATE DATA MATCH EVENTS TO DATABASE
            $matchEvents->update($data);

            return back()->with('success', 'Data berhasil diupdate');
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
            $matchEvents = MatchEvents::select('id', 'match_detail_id', 'tim_id', 'peristiwa')->find($id);
            $data = [
                'pertandingan_id' => MatchDetails::find($matchEvents->match_detail_id)->pertandingan_id,
                'tim_id'          => $matchEvents->tim_id
            ];
            $pertandingan = Pertandingan::select('id', 'tim_tuan_rumah_id', 'tim_tamu_id', 'skor_tuan_rumah', 'skor_tamu')->findOrFail($data['pertandingan_id']);
            if ($matchEvents->peristiwa == 'GOL') {
                $this->updateSkor($data, $pertandingan, 'delete');
            }
            $matchEvents->delete();
            // $this->helper->publishEvent($data, $pertandingan);

            return back()->with('success', 'Data berhasil dihapus');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION UPDATE SKOR
    // ============================== //
    public function updateSkor($data, $update, $reason = null)
    {
        $field = $update->tim_tuan_rumah_id == $data['tim_id'] ? 'skor_tuan_rumah' : 'skor_tamu';
        $data = [
            $field => !$reason ? $update->$field + 1 : $update->$field - 1,
        ];
        $update->update($data);
        return $data;
    }
}
