<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Exception;

class FixturesController extends Controller
{


    // ============================== //
    // FUNCTION INDEX
    // ============================== //
    public function index()
    {
        try {
            return view('fixtures.index');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
