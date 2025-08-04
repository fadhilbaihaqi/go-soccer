<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\MatchDetails;
use App\Models\MatchEvents;
use App\Models\Squad;
use App\Models\Pertandingan;
use App\Models\Turnamen;
use App\Models\Pendaftaran;
use App\Helpers\ResponseFormatter;
use Illuminate\Support\Facades\Validator;
use Exception;
use App\Models\TransactionAstrapay;
use Firebase\JWT\JWT;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class AstrapayController extends Controller
{


    // ========================== //
    // API CREATE RSA
    // ========================== //
    public function createRSA(Request $request)
    {
        try {
            $ec     = $request->input('ec') ?? "1c68ff26b2b45d6d37eb58a70a89d1e5";
            $result = $this->helper->createRSA($ec);
            if (!$result) {
                return ResponseFormatter::error("EC Not Found", 404);
            }

            return ResponseFormatter::success($result, 200);
        } catch (Exception $e) {
            return ResponseFormatter::error($e->getMessage());
        }
    }


    // ============================ //
    // API CREATE ACCESS TOKEN B2B
    // ============================ //
    public function createAccessTokenB2B(Request $request)
    {
        try {
            $ec = $request->input('ec') ?? "1c68ff26b2b45d6d37eb58a70a89d1e5";

            // GENERATE ACCESS TOKEN
            return $resultB2B = $this->helper->generateAccessToken($ec);
            if (!isset($resultB2B['access_token'])) {
                return $resultB2B;
            }

            return $resultB2B['response'];
        } catch (Exception $e) {
            return ResponseFormatter::error($e->getMessage());
        }
    }


    // ============================ //
    // API CREATE PAYMENT H2H
    // ============================ //
    public function createPaymentH2H(Request $request)
    {
        
        try {
            // VALIDATION REQUIRED INPUT
            $request->validate([
                'user_id'     => ['required', 'uuid'],
                'tim_id'      => ['required', 'uuid'],
                'harga'       => ['required', 'string', 'max:255'],
                'description' => ['required', 'string', 'max:255'],
                'age_groups'  => ['required', 'string', 'max:255'],
            ]);

            $ec          = $request->input('ec') ?? "1c68ff26b2b45d6d37eb58a70a89d1e5";
            $harga       = $request->input('harga');
            $description = $request->input('description');
            $userId      = $request->input('user_id');
            $turnamenId  = $request->input('turnamen_id') ?? null;
            $timId       = $request->input('tim_id') ?? null;
            $ageGroups   = $request->input('age_groups');

            $ifExist = Pendaftaran::where('turnamen_id', $turnamenId)->where('user_id', $userId)->where('pembayaran', 0)->count();
            if ($ifExist > 0) {
                // DELETE DATA FORM PENDAFTARAN
                Pendaftaran::where('turnamen_id', $turnamenId)->where('user_id', $userId)->delete();
            }


            // GENERATE ACCESS TOKEN
            $resultB2B = $this->helper->generateAccessToken($ec);
            if (!isset($resultB2B['access_token'])) {
                return $resultB2B;
            }

            // RETRIVE DATA FOR GENERATE ACCESS TOKEN
            $xClientKey   = $resultB2B['client_id'];
            $merchantId   = $resultB2B['merchant_id'];
            $clientSecret = $resultB2B['client_secret'];
            $accessToken  = $resultB2B['access_token'];
            $xTimestamp   = $resultB2B['timestamp'];

            // GENERATE PAYLOAD SIGNATUR SERVICE
            $endpointUrl    = "/merchant-service/snap/v1.0/debit/payment-host-to-host";
            $trxReferenceNo = "TRX" . date("Ymd") . mt_rand(100000, 999999);

            $requestBody = [
                "partnerReferenceNo" => $trxReferenceNo,
                "merchantId"         => $merchantId,
                "amount"             => [
                    "value"          => $harga,
                    "currency"       => "IDR"
                ],
                "additionalInfo"     => [
                    "description"    => $description
                ]
            ];
            $requestBodyJson = json_encode($requestBody);

            // CREATE SIGNATURE SERVICE
            $signatureService = $this->helper->createSignatureService("POST", $endpointUrl, $accessToken, $requestBodyJson, $xTimestamp, $clientSecret);

            // PAYLOAD FOR HIT API PAYMENT HOST TO HOST
            $externalId = (string)$this->helper->generateUniqueNumeric();
            $url        = env('SANDBOX') . $endpointUrl;

            $headers = [
                'Authorization: Bearer ' . $accessToken,
                'Content-Type: application/json',
                'x-timestamp: ' . $xTimestamp,
                'x-signature: ' . $signatureService,
                'x-partner-id: ' . $xClientKey,
                'x-external-id: ' . $externalId,
                'channel-id: ' . "00854"
            ];

            $body = [
                "partnerReferenceNo" => $trxReferenceNo,
                "merchantId"         => $merchantId,
                "amount"             => [
                    "value"          => $harga,
                    "currency"       => "IDR"
                ],
                "additionalInfo"     => [
                    "description"    => $description
                ]
            ];
            $body = json_encode($body);

            // SEND API PAYMENT H2H
            $responseH2H = json_decode($this->helper->makeCurlRequest($url, "POST", $headers, $body), true);
            if ($responseH2H['responseCode'] != "2005400") {
                return $responseH2H;
            }

            $data = [
                "partner_reference_no" => $trxReferenceNo,
                "mid"                  => $merchantId,
                "client_id"            => $xClientKey,
                "x_timestamp"          => $xTimestamp,
                "harga"                => $harga,
                "external_id"          => (int)$externalId,
                "user_id"              => $userId,
                "turnamen_id"          => $turnamenId,
                "tim_id"               => $timId,
            ];

            // CREATE ASSET PAYMENT FOR SOCCER ACADEMIA
            TransactionAstrapay::create($data);

            // CREATE PENDAFTARAN
            Pendaftaran::create([
                'turnamen_id'      => $turnamenId,
                'tim_id'           => $timId,
                'user_id'          => $userId,
                'trx_reference_no' => $trxReferenceNo,
                'age_groups'       => $ageGroups
            ]);

            return $responseH2H;
        } catch (Exception $e) {
            return ResponseFormatter::error($e->getMessage());
        }
    }


    // ============================ //
    // API STATUS PAYMENT
    // ============================ //
    public function statusPaymentH2H(Request $request)
    {
        try {
            // VALIDATION REQUIRED INPUT
            $request->validate([
                'trx_id' => ['required'],
                'harga'  => ['required', 'max:255'],
            ]);

            $ec             = $request->input('ec') ?? "1c68ff26b2b45d6d37eb58a70a89d1e5";
            $harga          = $request->input('harga');
            $trxReferenceNo = $request->input('trx_id');

            // GENERATE ACCESS TOKEN
            $resultB2B = $this->helper->generateAccessToken($ec);
            if (!isset($resultB2B['access_token'])) {
                return $resultB2B;
            }

            // GENERATE PAYLOAD SIGNATUR SERVICE
            $endpointUrl = "/merchant-service/snap/v1.0/debit/status";

            $requestBody = [
                "originalPartnerReferenceNo" => $trxReferenceNo, // ID transaksi dari Merchant/Partner (Merchant/Partner Transaction ID)
                "originalReferenceNo"        => "",              // ID transaksi dari AstraPay
                "serviceCode"                => "54",
                "amount"                     => [
                    "value"                  => $harga,
                    "currency"               => "IDR"
                ]
            ];
            $requestBodyJson = json_encode($requestBody);

            // CREATE SIGNATURE SERVICE
            $signatureService = $this->helper->createSignatureService("POST", $endpointUrl, $resultB2B['access_token'], $requestBodyJson, $resultB2B['timestamp'], $resultB2B['client_secret']);

            // PAYLOAD FOR HIT API STATUS PAYMENT HOST TO HOST
            $externalId = (string)$this->helper->generateUniqueNumeric();
            $url        = env('SANDBOX') . $endpointUrl;

            $headers = [
                'Authorization: Bearer ' . $resultB2B['access_token'],
                'Content-Type: application/json',
                'x-timestamp: ' . $resultB2B['timestamp'],
                'x-signature: ' . $signatureService,
                'x-partner-id: ' . $resultB2B['client_id'],
                'x-external-id: ' . $externalId,
                'channel-id: ' . "00155"
            ];

            $body = [
                "originalPartnerReferenceNo" => $trxReferenceNo,
                "originalReferenceNo"        => "",
                "serviceCode"                => "54",
                "amount"                     => [
                    "value"                  => $harga,
                    "currency"               => "IDR"
                ],
            ];
            $body = json_encode($body);

            // SEND API STATUS PAYMENT H2H
            // return json_decode($this->helper->makeCurlRequest($url, "POST", $headers, $body), true);
            return $this->helper->makeCurlRequestz($url, "POST", $headers, $body);

            // FOR TESTING CURL
            // $responseH2H = $this->helper->makeCurlRequestz($url, "POST", $headers, $body);
            // $responseH2H1 = json_decode($responseH2H['response'], true);
            // $responseH2H2 = $responseH2H['data'];

            // return [
            //     $responseH2H1,
            //     $responseH2H2
            // ];
        } catch (Exception $e) {
            return ResponseFormatter::error($e->getMessage());
        }
    }

    // ============================ //
    // API ADDITIONAL PDF
    // ============================ //
    public function additionalPDF(Request $request)
    {
        try {
            $id           = $request->input('id');
            $pertandingan = Pertandingan::with(['turnamen', 'tuanRumah', 'timTamu', 'matchDetail'])->find($id);
            $matchDetail  = MatchDetails::where('pertandingan_id', $pertandingan->id)->first();
            $event        = MatchEvents::with(['pemain'])->where('match_detail_id', $matchDetail->id)->orderBy('waktu')->get();
            $squadJson    = Squad::with(['tim'])->where('pertandingan_id', $id)->get();
            $squad        = $this->helper->getSquadByTim($squadJson);

            // GET ENCRYP TURNAMEN
            $turnamen = Turnamen::select('encrypt', 'nama_turnamen', 'foto')->where('id', $pertandingan->turnamen_id)->first();

            $data = [
                "logo_turnamen"           => "https://socceracademia.id/storage/" . $turnamen->foto,
                'nama_turnamen'           => $turnamen->nama_turnamen,
                'pertandingan'            => [
                    'tuan_rumah_id'       => $pertandingan->tuanRumah->id,
                    'tuan_rumah'          => $pertandingan->tuanRumah->nama_tim,
                    'pelatih_tuan_rumah'  => $pertandingan->tuanRumah->pelatih,
                    'tim_tamu_id'         => $pertandingan->timTamu->id,
                    'tim_tamu'            => $pertandingan->timTamu->nama_tim,
                    'pelatih_tim_tamu'    => $pertandingan->timTamu->pelatih,
                    'skor_tuan_rumah'     => $pertandingan->skor_tuan_rumah,
                    'skor_tamu'           => $pertandingan->skor_tamu,
                    'stadion'             => $pertandingan->stadion,
                    'waktu'               => $pertandingan->tanggal . ' ' . date("H:i", strtotime($pertandingan->waktu)),
                    'cuaca'               => $matchDetail->cuaca,
                    'penonton'            => $matchDetail->penonton,
                    'wasit'               => $matchDetail->wasit,
                    'asisten_wasit_1'     => $matchDetail->assisten_wasit_1,
                    'asisten_wasit_2'     => $matchDetail->assisten_wasit_2,
                    'wasit_cadangan'      => $matchDetail->wasit_cadangan,
                    'penilai_wasit'       => $matchDetail->penilai_wasit,
                    'match_commisioner'   => $matchDetail->match_commisioner,
                    'general_coordinator' => $matchDetail->general_coordinator,
                    'media_officer'       => $matchDetail->media_officer,
                    'jersey'              => $matchDetail->jersey_home . '-' . $matchDetail->jersey_away,
                    'jersey_home'         => $matchDetail->jersey_home,
                    'jersey_away'         => $matchDetail->jersey_away,
                ],
                'date'                    => $pertandingan->tanggal,
                'squad_tuan_rumah'        => $squad[0],
                'squad_tamu'              => $squad[1],
                'event'                   => $event
            ];

            $directory = Storage::disk('public')->path('assets/turnamen/' . $turnamen->encrypt . '/');

            // GENERATE PDF
            $pdf = PDF::loadView('match_result_pdf', ["data" => $data]);
            $pdf->setPaper('a4', 'portrait');
            $namefile =  'match-result-' . $id . '.pdf';
            $pdf->save($directory . $namefile);

            return ResponseFormatter::success([
                "responseCode"    => 2005600,
                "responseMessage" => "Create PDF Success"
            ]);
        } catch (Exception $e) {
            return ResponseFormatter::error($e->getMessage());
        }
    }



    // ======================================= MY API FOR ASTRAPAY START ======================================= //


    // ========================== //
    // FUNCTION FOR ACCESS TOKEN  // 
    // ========================== //
    public function accessToken(Request $request)
    {
        try {
            // REQUEST HEADER
            $headers   = $request->header();
            $validator = Validator::make($headers, [
                'x-client-key' => ['required', 'max:255'],
                'x-timestamp'  => ['required'],
                'x-signature'  => ['required'],
            ]);

            if ($validator->fails()) {
                return ResponseFormatter::error($validator->errors()->first());
            }

            $xSignature = $request->header('x-signature');
            $xTimestamp = $request->header('x-timestamp');

            $ec = $request->input('ec') ?? "1c68ff26b2b45d6d37eb58a70a89d1e5";
            // GENERATE ACCESS TOKEN
            $resultB2B = $this->helper->generateAccessTokenforAstrapay($ec, $xTimestamp);
            if (!isset($resultB2B['access_token'])) {
                return $resultB2B;
            }

            return $resultB2B['response'];

            // $xSignature = $request->header('x-signature');
            // $xTimestamp = $request->header('x-timestamp');
            // $xClientKey = $request->header('x-client-key');

            // // VALIDATION CLIENT ID
            // if ($xClientKey != env('SC_CLIENT_ID')) {
            //     return ResponseFormatter::error("Client ID Not Found", 404);
            // }

            // $currentTime = time();
            // $expiryTime  = $currentTime + 3600; // 1 hour

            // // Payload JWT
            // $payload = array(
            //     "exp"            => $expiryTime,  // Waktu kadaluarsa token
            //     "iat"            => $currentTime, // Waktu token diterbitkan
            //     "jti"            => uniqid(),     // ID token unik
            //     "iss"            => "https://socceracademia.com/",
            //     "aud"            => "account",
            //     "sub"            => "689e2561-9941-438f-82c0-56fc5d4afe0c",
            //     "typ"            => "Bearer",
            //     "acr"            => "1",
            //     "admin"          => true,
            //     "scope"          => "billing",
            //     "client_id"      => rtrim(base64_encode(env('SC_CLIENT_ID')), "="),
            //     "preferred_user" => rtrim(base64_encode(env('SC_CLIENT_SECRET')), "="),
            //     "xTimestamp"     => $xTimestamp,
            // );

            // // Encode token JWT
            // $jwt = JWT::encode($payload, env('JWT_SECRET_KEY'), 'HS256');

            // return ResponseFormatter::success([
            //     "accessToken" => $jwt,
            //     "tokenType"   => "Bearer",
            //     "expiresIn"   => "3600",
            //     "xTimestamp"  => $xTimestamp,
            // ]);
        } catch (Exception $e) {
            return ResponseFormatter::error($e->getMessage());
        }
    }


    // ========================== //
    // FUNCTION FOR NOTIFY        //
    // ========================== //
    public function notify(Request $request)
    {
        try {
            // REQUEST HEADER
            $headers   = $request->header();
            $validator = Validator::make($headers, [
                'authorization' => ['required'],
                'x-timestamp'   => ['required'],
                'x-signature'   => ['required'],
                'x-partner-id'  => ['required'],
                'x-external-id' => ['required', 'max:36'],
                'channel-id'    => ['required']
            ]);

            if ($validator->fails()) {
                return ResponseFormatter::error($validator->errors()->first());
            }

            // RETRIVE DATA FOR PAYLOAD HEADER
            $token            = $headers['authorization'][0];
            $token            = substr($token, 7); // Remove Bearer
            $timestamp        = $headers['x-timestamp'][0];
            $xPartnerId       = $headers['x-partner-id'][0];
            $xExternalId      = $headers['x-external-id'][0];
            $signatureService = $headers['x-signature'][0];
            $channelId        = $headers['channel-id'][0];

            // RETRIVE DATA FOR PAYLOAD BODY
            $bodyRaw                    = $request->all();
            $originalPartnerReferenceNo = $bodyRaw['originalPartnerReferenceNo'] ?? "";
            $originalReferenceNo        = $bodyRaw['originalReferenceNo']; // AstraPay Transaction ID
            $merchantId                 = $bodyRaw['merchantId'];
            $latestTransactionStatus    = $bodyRaw['latestTransactionStatus'];
            $finishedTime               = $bodyRaw['finishedTime'];
            $harga                      = $bodyRaw['amount']['value'];
            $currency                   = $bodyRaw['amount']['currency'];

            // VALIDATION MARCHANT ID
            // if ($merchantId != env('SOCCER_MID') && $merchantId != env('SC_MID')) {
            //     return ResponseFormatter::error("Merchant ID Not Found", 404);
            // }
            // VALIDATION TRANSACTION STATUS
            $validationTrx = $this->helper->checkStatusPayment($harga, $originalPartnerReferenceNo);
            if ($validationTrx['responseCode'] != 2005500) {
                return $validationTrx;
            }

            // UPDATE PEMBAYARAN PADA TABEL PENDAFTARAN
            Pendaftaran::where('trx_reference_no', $originalPartnerReferenceNo)->update(['pembayaran' => true]);

            return ResponseFormatter::success([
                "responseCode"    => 2005600,
                "responseMessage" => "Request has been processed successfully"
            ]);
        } catch (Exception $e) {
            return ResponseFormatter::error($e->getMessage());
        }
    }


    // ======================================== MY API FOR ASTRAPAY END ======================================== //
}
