<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Exception;

class MathcesController extends Controller
{


    // ============================== //
    // FUNCTION INDEX
    // ============================== //
    public function index()
    {
        try {
            return view('matches.index');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // =============================== //
    // FUNCTION MATCHRESULT
    // ============================== //
    public function matchresult()
    {
        try {
            return view('matches.matchresult');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION MATCHRESULT
    // ============================== //
    public function matchdetails()
    {
        try {
            return view('matches.match_details');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
