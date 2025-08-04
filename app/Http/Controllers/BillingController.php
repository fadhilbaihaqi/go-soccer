<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Exception;
use App\Models\TransactionAstrapay;

class BillingController extends Controller
{


    // ================================ //
    // FUNCTION BILLING UPDATE STATUS   //
    // ================================ //
    public function billingUpdateStatus()
    {
        try {
            $trxId = request('merchantTransactionId');
            if ($trxId == null) {
                return redirect()->to(route('turnamen.indexFront'))->with('error', 'Pembayaran gagal');
            }

            // Get Transaction
            $transaction = TransactionAstrapay::select('harga', 'turnamen_id', 'astrapay_trx_id')->where('partner_reference_no', $trxId)->first();
            if ($transaction == null) {
                return redirect()->to(route('turnamen.indexFront'))->with('error', 'Pembayaran gagal');
            }

            // HIT API STATUS PAYMENT H2H
            $response =  $this->helper->statusPaymentH2H(null, $transaction->harga, $trxId, $transaction->astrapay_trx_id);
            if ($response['responseCode'] != '2005500' || $response['responseMessage'] != 'Successful') {
                return redirect()->to(route('turnamen.indexFront'))->with('error', 'Pembayaran gagal');
            }

            // UPDATE TRANSACTION
            $data = [
                'latest_transaction_status' => $response['latestTransactionStatus'],
                'finished_time'             => $response['paidTime'],
            ];

            // UPDATE TRANSACTION
            TransactionAstrapay::where('partner_reference_no', $trxId)->update($data);

            return redirect()->to(route('turnamen.going_front', ['id' => $transaction->turnamen_id]))->with('success', 'Pembayaran berhasil');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
