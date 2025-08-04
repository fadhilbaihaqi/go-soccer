<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\DB;
use App\Models\Turnamen;

class PointTableController extends Controller
{


    // ============================== //
    // FUNCTION INDEX
    // ============================== //
    public function index()
    {
        try {
            $currentDate   = date('Y-m-d');
            $goingTurnamen = Turnamen::getTurnamen($currentDate, 'going');

            return view('point_table.index', [
                'goingTurnamen' => $goingTurnamen
            ]);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION POINT TABLE DETAIL
    // ============================== //
    public function pointTableDetail($id)
    {
        try {
            $namaTurnamen = Turnamen::where('id', $id)->first()->nama_turnamen;
            $klasemen     = DB::table('views_point')->where('turnamen_id', $id)
                ->leftJoin('tim', 'views_point.tim_id', '=', 'tim.id')
                ->select('views_point.*', 'tim.nama_tim', 'tim.logo')
                ->orderBy('point', 'desc')->get();

            return view('point_table.detail', [
                'klasemen'     => $klasemen,
                'namaTurnamen' => $namaTurnamen
            ]);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
