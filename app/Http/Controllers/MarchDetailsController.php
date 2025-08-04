<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MatchDetails;
use App\Models\MatchEvents;
use App\Models\Pertandingan;
use App\Models\Squad;
use Exception;

class MarchDetailsController extends Controller
{


    // ============================== //
    // FUNCTION INDEX
    // ============================== //
    public function index()
    {
        try {
            $matchDetails = MatchDetails::paginate(10);

            return view('backend.match_details.index', [
                'title'         => 'Match Details',
                'match_details' => $matchDetails
            ]);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION MATCH DETAILS
    // ============================== //
    public function match_details()
    {
        try {
            return view('match_details.match_details');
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
            return view('match_details.create');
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
                'pertandingan_id'     => 'required',
                'stadion'             => 'required',
                'cuaca'               => 'required',
                'suhu'                => 'required',
                'wasit'               => 'required',
                'assisten_wasit_1'    => 'required',
                'assisten_wasit_2'    => 'required',
                'match_commisioner'   => 'required',
                'general_coordinator' => 'required',
                'media_officer'       => 'required',
            ]);

            $data = $request->all();
            MatchDetails::create($data);

            return redirect()->route('match_details.index')->with('success', 'Match Details created successfully');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION SHOW
    // ============================== //
    public function show($id)
    {
        try {
            $pertandingan = Pertandingan::with(['turnamen', 'tuanRumah', 'timTamu', 'matchDetail'])->find($id);
            $matchDetail  = MatchDetails::where('pertandingan_id', $pertandingan->id)->first();
            $event        = MatchEvents::with(['pemain'])->where('match_detail_id', $matchDetail->id)->orderByRaw('CAST(waktu AS UNSIGNED) ASC')->get();
            $squadJson        = Squad::with(['tim'])->where('pertandingan_id', $id)->get();
            $squad = $this->helper->getSquadByTim($squadJson);
            return view('backend.pertandingan.matchDetail', [
                'title'        => 'Detail Pertandingan',
                'pertandingan' => $pertandingan,
                'event'        => $event,
                'squad'        => $squad,
            ]);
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
            $matchDetails = MatchDetails::find($id);

            return view('match_details.edit', [
                'title'         => 'Match Details',
                'match_details' => $matchDetails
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
                'cuaca'               => 'required',
                'penonton'            => 'required',
                'suhu'                => 'required',
                'wasit'               => 'required',
                'assisten_wasit_1'    => 'required',
                'assisten_wasit_2'    => 'required',
                'wasit_cadangan'      => 'required',
                'penilai_wasit'       => 'required',
                'jersey_home'         => 'required',
                'jersey_away'         => 'required',
                'match_commisioner'   => 'required',
                'general_coordinator' => 'required',
                'media_officer'       => 'required',
                'first_half'          => 'required',
                'second_half'         => 'required',
            ];
            $match = $request->validate($rules);

            $matchDetails = MatchDetails::where('pertandingan_id', $id);
            $matchDetails->update($match);

            $rules = [];
            if ($request->stadion) {
                $rules['stadion'] = 'required';
            }
            $pertandingan = $request->validate($rules);
            Pertandingan::findOrFail($id)->update($pertandingan);

            return back()->with('success', 'Match Details updated successfully');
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
            $matchDetails = MatchDetails::find($id);
            $matchDetails->delete();

            return redirect()->route('match_details.index')->with('success', 'Match Details deleted successfully');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION SHOW
    // ============================== //
    public function detail($id)
    {
        try {
            $matchDetails = MatchDetails::find($id);

            return view('match_details.detail', [
                'title'        => 'Match Details',
                'match_details' => $matchDetails
            ]);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
