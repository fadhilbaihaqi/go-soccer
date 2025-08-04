<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Exception;

class FeaturesController extends Controller
{


    // ============================== //
    // FUNCTION INDEX
    // ============================== //
    public function index()
    {
        try {
            return view('features.index');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION GROUP
    // ============================== //
    public function group()
    {
        try {
            return view('features.group');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION KNOCK OUT
    // ============================== //
    public function knock_out()
    {
        try {
            return view('features.bagan_knock_out');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
