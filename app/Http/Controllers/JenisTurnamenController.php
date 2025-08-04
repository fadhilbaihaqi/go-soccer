<?php

namespace App\Http\Controllers;

use App\Models\JenisTurnamen;
use Illuminate\Http\Request;
use Exception;

class JenisTurnamenController extends Controller
{


    // ============================== //
    // FUNCTION INDEX
    // ============================== //
    public function index()
    {
        try {
            $jenisTurnamen = JenisTurnamen::paginate(10);

            return view('backend.jenis_turnamen.index', [
                'jenisTurnamen' => $jenisTurnamen,
                'title'         => 'Jenis Turnamen'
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
            return view('backend.jenis_turnamen.create');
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
            // VALIDATION
            $request->validate([
                'nama_jenis_turnamen' => 'required',
            ]);

            $data = $request->all();

            // CREATE DATA JENIS TURNAMEN TO DATABASE
            JenisTurnamen::create($data);

            return redirect()->route('jenis_turnamen.index')->with('success', 'Data berhasil ditambahkan');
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
            $jenisTurnamen = JenisTurnamen::findOrFail($id);

            return view('jenis_turnamen.edit', [
                'jenisTurnamen' => $jenisTurnamen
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
            // VALIDATION
            $request->validate([
                'nama_jenis_turnamen' => 'required',
            ]);

            $data             = $request->all();
            $jenisTurnamen = JenisTurnamen::findOrFail($id);
            $jenisTurnamen->update($data);

            return redirect()->route('jenis_turnamen.index')->with('success', 'Data berhasil diubah');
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
            $jenisTurnamen = JenisTurnamen::findOrFail($id);
            $jenisTurnamen->delete();

            return redirect()->route('jenis_turnamen.index')->with('success', 'Data berhasil dihapus');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
