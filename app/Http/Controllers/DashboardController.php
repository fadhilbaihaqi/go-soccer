<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\Turnamen;
use Exception;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // ============================== //
    // FUNCTION INDEX
    // ============================== //
    public function index()
    {
        try {
            $turnamen = Pendaftaran::getMyTurnamen(session('user')->id);

            return view('backend.dashboard.index', [
                'title'    => 'Dashboard',
                'turnamen' => $turnamen,
            ]);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION INDEX FRONT
    // ============================== //
    public function indexFront()
    {
        try {
            // $openTurnamen = Turnamen::getTurnamen(date('Y-m-d'), 'open');
            $turnamen = Pendaftaran::with(['turnamen' => function ($t) {
                return $t->with('pendaftar')->where('tanggal_mulai', '>', date('Y-m-d'));
            }])->where('user_id', session('user')->id)->get();
            $goingTurnamen = Pendaftaran::with(['turnamen' => function ($t) {
                return $t->with('pendaftar')->where('turnamen.tanggal_mulai', '<=', date('Y-m-d'))
                    ->where('turnamen.tanggal_selesai', '>=', date('Y-m-d'));
            }])->where('user_id', session('user')->id)->get();

            return view('dashboard.index', [
                'title' => 'Dashboard',
                'turnamen' => $turnamen,
                // 'openTurnamen' => $openTurnamen,
                'goingTurnamen' => $goingTurnamen,
            ]);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
