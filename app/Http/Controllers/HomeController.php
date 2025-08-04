<?php

namespace App\Http\Controllers;

use App\Models\Turnamen;
use Illuminate\Http\Request;
use Exception;

class HomeController extends Controller
{


    // ============================== //
    // FUNCTION INDEX
    // ============================== //
    public function index()
    {
        try {
            $currentDate = date('Y-m-d');
            $search      = request('nama_turnamen') ?? null;
            $turnamen = [
                'open'  => Turnamen::getTurnamen($currentDate, 'open', $search),
                'going' => Turnamen::getTurnamen($currentDate, 'going', $search),
                'close' => Turnamen::getTurnamen($currentDate, null, $search)
            ];
            $title = 'Home';
            return view('home.index', compact('turnamen', 'title'));
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
