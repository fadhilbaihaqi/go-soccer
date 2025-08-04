<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Exception;

class NewsController extends Controller
{


    // ============================== //
    // FUNCTION INDEX
    // ============================== //
    public function index()
    {
        try {
            return view('news.index');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
