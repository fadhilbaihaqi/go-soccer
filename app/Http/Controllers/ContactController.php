<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Exception;

class ContactController extends Controller
{


    // ============================== //
    // FUNCTION INDEX
    // ============================== //
    public function index()
    {
        try {
            return view('contact.index');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
