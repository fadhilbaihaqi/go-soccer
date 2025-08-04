<?php

namespace App\Http\Controllers;

use App\Models\FaseGrup;
use App\Models\TurnamenGrup;
use Exception;
use Illuminate\Http\Request;

class FaseGrupController extends Controller
{
    // ============================== //
    // FUNCTION STORE GRUP
    // ============================== //
    public function store(Request $request)
    {
        try {
            // VALIDATION
            $request->validate([
                'nama_fase' => 'required',
                'turnamen_id' => 'required',
            ]);

            $data = $request->all();

            // CREATE DATA TO DATABASE
            FaseGrup::create($data);

            return back()->with('success', 'Data berhasil ditambahkan');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    
    // ============================== //
    // FUNCTION STORE TIM TO GRUP
    // ============================== //
    public function storeToGroup(Request $request)
    {
        try {
            // VALIDATION
            $request->validate([
                'fase_grup_id' => 'required',
                'tim_id' => 'required',
            ]);

            $data = $request->all();

            // CREATE DATA TO DATABASE
            TurnamenGrup::create($data);

            return back()->with('success', 'Data berhasil ditambahkan');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    // ============================== //
    // FUNCTION UPDATE TIM TO GRUP
    // ============================== //
    public function update(Request $request, $id)
    {
        try {
            // VALIDATION
            $request->validate([
                'nama_fase' => 'required',
                'turnamen_id' => 'required',
            ]);

            $data = $request->all();

            // UPDATE DATA TO DATABASE
            FaseGrup::find($id)->update($data);

            return back()->with('success', 'Data berhasil diubah');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    // ============================== //
    // FUNCTION DELETE TIM FROM GRUP
    // ============================== //
    public function deleteFromGroup($id)
    {
        try {
            // DELETE DATA FROM DATABASE
            TurnamenGrup::find($id)->delete();

            return back()->with('success', 'Data berhasil dihapus');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


}
