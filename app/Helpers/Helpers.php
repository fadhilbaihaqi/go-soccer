<?php

namespace App\Helpers;

use Pusher\Pusher;

class Helpers
{

    public static $ageGroups = ['senior', 'u23', 'u21', 'u18', 'u16', 'u14', 'u12', 'u10', 'u8'];
    // ================================= //
    // FUNCTION GENERATE SLUG
    // ================================= //
    public function generateSlug()
    {
        $characters = 'abcdefghijklmnopqrstuvwxyz';
        $shuffled   = str_shuffle($characters);
        $slug       = substr($shuffled, 0, -25);
        $slug      .= bin2hex(random_bytes(5)) . "-e" . date('dthis');

        return $slug;
    }


    // ================================= //
    // FUNCTION GENERATE RANDOM STRING
    // ================================= //
    function generateRandomString($panjang)
    {
        $karakter        = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $panjangKarakter = strlen($karakter);
        $randomString    = '';

        for ($i = 0; $i < $panjang; $i++) {
            $randomString .= $karakter[rand(0, $panjangKarakter - 1)];
        }

        return $randomString;
    }


    // ================================= //
    // CREATE CHECKBOX PEMAIN
    // ================================= //
    function createRadioPemain($data)
    {
        $no = 1;
        $checkbox = '';
        foreach ($data as $key => $value) {
            $checkbox .= '<div class="row">
                            <div class="col-lg-4 fw-bold border p-2">[' . $value['no_punggung'] . '] ' . $value['nama_lengkap'] . ' - ' . $value['nama_punggung'] . '</div>
                            <div class="col-lg-2 fw-bold text-center border p-2"><input class="form-check-input" value="LINEUP#' . $value['nama_lengkap'] . ' - ' . $value['nama_punggung'] . '#' . $value['no_punggung'] . '#' . $value['id'] . '" type="radio" name="pemain' . $no . '" required></div>
                            <div class="col-lg-3 fw-bold text-center border p-2"><input class="form-check-input" value="SUBSTITUTION#' . $value['nama_lengkap'] . ' - ' . $value['nama_punggung'] . '#' . $value['no_punggung'] . '#' . $value['id'] . '" type="radio" name="pemain' . $no . '" required></div>
                            <div class="col-lg-3 fw-bold text-center border p-2"><input class="form-check-input" value="NOT-PLAYED#' . $value['nama_lengkap'] . ' - ' . $value['nama_punggung'] . '#' . $value['no_punggung'] . '#' . $value['id'] . '" type="radio" name="pemain' . $no . '" required checked></div>
                        </div>';
            $no++;
        }

        return $checkbox;
    }


    // ================================= //
    // CREATE SELECT PEMAIN
    // ================================= //
    function createSelectPemain($data, $selected = null)
    {
        $option = '';

        foreach ($data as $key => $value) {
            $chooseOption = $selected ? ($value['id'] == $selected->pemain_id ? 'selected' : '') : '';
            $option .= '<option value="' . $value['id'] . '"  ' . $chooseOption . '>[' . $value['no_punggung'] . '] ' . $value['nama_lengkap'] . ' - ' . $value['nama_punggung'] . '</option>';
        }
        $name = $selected ? 'pemain_id_update' : 'pemain_id';
        $select = '<select name="' . $name . '" id="' . $name . '" class="form-select" required>
        <option value="" selected disabled>-Pilih Pemain-</option>
        ' . $option . '
        </select>';

        return $select;
    }


    // ================================= //
    // GET SQUAD BY TIM
    // ================================= //
    function getSquadByTim($squad)
    {
        $data = [];
        foreach ($squad as $key => $value) {
            $data[] = [
                'tim_id' => $value['tim_id'],
                'nama_tim' => $value->tim->nama_tim,
                'squad' => json_decode($value['squad']),
            ];
        }

        return $data;
    }

    // ================================= //
    // MATCH RESULT
    // ================================= //
    function matchResult($skor)
    {
        $result = '';
        if ($skor['skor_tuan_rumah'] > $skor['skor_tamu']) {
            $result .= 'W-L';
        } else if ($skor['skor_tuan_rumah'] < $skor['skor_tamu']) {
            $result .= 'L-W';
        } else {
            $result .= 'D-D';
        }

        return $result;
    }

    // =================================== //
    // GENERATE CRUL
    // =================================== //
    function makeCurlRequest($url, $method = 'GET', $headers = [], $body = null)
    {
        $ch = curl_init($url);

        // SET cURL OPTIONS
        $options = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST  => $method,
        ];

        if (!empty($headers)) {
            $options[CURLOPT_HTTPHEADER] = $headers;
        }

        if ($method === 'POST' && !is_null($body)) {
            $options[CURLOPT_POSTFIELDS] = $body;
        }

        curl_setopt_array($ch, $options);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            echo 'cURL error: ' . curl_error($ch);
        }

        curl_close($ch);

        return $response;
    }

    function makeCurlRequestz($url, $method = 'GET', $headers = [], $body = null)
    {
        $ch = curl_init($url);

        // SET cURL OPTIONS
        $options = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST  => $method,
        ];

        if (!empty($headers)) {
            $options[CURLOPT_HTTPHEADER] = $headers;
        }

        if ($method === 'POST' && !is_null($body)) {
            $options[CURLOPT_POSTFIELDS] = $body;
        }

        curl_setopt_array($ch, $options);

        // Build the cURL command for debugging
        $curlCommand = "curl --location '$url' \\\n";
        foreach ($headers as $header) {
            $curlCommand .= "--header '$header' \\\n";
        }
        if ($method === 'POST' && !is_null($body)) {
            $jsonBody = json_encode(json_decode($body), JSON_PRETTY_PRINT);
            $curlCommand .= "--data '$jsonBody' \\\n";
        }
        // $curlCommand .= "--request $method";

        $datas =  "Generated cURL command for debug:\n$curlCommand\n";

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            echo 'cURL error: ' . curl_error($ch);
        }

        curl_close($ch);

        // return [
        //     "response" => $response,
        //     "request" => $datas
        // ];

        $responseJson = str_replace("\\", "", $response);
        // Remove backslashes and newlines
        $clean_curl_command = str_replace(array("\n"), "", $datas);

        return [
            "response"      => json_decode($responseJson, true),
            "request"       => $clean_curl_command,
        ];
    }


    // ================================= //
    // PUBLISH EVENT
    // ================================= //
    public function publishEvent($request, $pertandingan, $delete = true)
    {
        $options = [
            'cluster' => env('PUSHER_APP_CLUSTER'),
            'useTLS' => true
        ];
        $pusher = new Pusher(
            env('PUSHER_APP_KEY'),
            env('PUSHER_APP_SECRET'),
            env('PUSHER_APP_ID'),
            $options
        );

        $data['message'] = 'hello world';
        $for = $request['tim_id'] == $pertandingan->tim_tuan_rumah_id ? 'tuan_rumah' : 'tim_tamu';
        $data['component'] = self::createComponent($request, $for);
        if (isset($request['skor'])) {
            $data[$for] = $request['skor'];
        }
        $pusher->trigger($request['pertandingan_id'], 'my-event', $data);
        return;
    }

    // ================================= //
    // CREATE COMPONENT FOR FRONT-END
    // ================================= //
    public function createComponent($request, $tim)
    {
        // CEK UNTUK TUAN RUMAH ATAU UNTUK TIM TAMU
        $comp = '';
        // $comp .= '<tr>';

        if ($tim == 'tuan_rumah') {
            $comp .= '<td style="width:30%;">[' . $request['pemain']->no_punggung . '] ' . $request['pemain']->nama_punggung . '</td>';
            $comp .= '<td style="width:5%;">' . self::getIcon($request['peristiwa']) . '</td>';
            $comp .= "<td>'" . $request['waktu'] . "</td>";
            $comp .= '<td></td>';
            $comp .= '<td></td>';
        } else {
            $comp .= '<td></td>';
            $comp .= '<td></td>';
            $comp .= "<td>'" . $request['waktu'] . "</td>";
            $comp .= '<td style="width:5%;">' . self::getIcon($request['peristiwa']) . '</td>';
            $comp .= '<td style="width:30%;">[' . $request['pemain']->no_punggung . '] ' . $request['pemain']->nama_punggung . '</td>';
        }
        // $comp .= '</tr>';
        return $comp;
    }

    function getIcon($peristiwa)
    {
        $icon = "";
        switch ($peristiwa) {
            case 'GOL':
                $icon = "<img src='" . asset('icon-events/ball.png') . "'width='20'>";
                break;
            case 'KUNING':
                $icon = "<img src='" . asset('icon-events/yellow-card.png') . "'width='20'>";
                break;
            case 'MERAH':
                $icon = "<img src='" . asset('icon-events/red-card.png') . "'width='20'>";
                break;
            case 'PERGANTIAN MASUK':
                $icon = "<img src='" . asset('icon-events/triangle-up.png') . "'width='20'>";
                break;
            case 'PERGANTIAN KELUAR':
                $icon = "<img src='" . asset('icon-events/triangle-down.png') . "'width='20'>";
                break;

            default:
                # code...
                break;
        }
        return $icon;
    }

    // =================================== //
    // GENERATE UNIQUE NUMERIC
    // =================================== //
    function generateUniqueNumeric()
    {
        $numeric  = rand(100000000000000000, 999999999999999999);
        $numeric1 = rand(100000000000000000, 999999999999999999);

        $result =  $numeric . $numeric1;
        return "$result";
    }

    // =================================== //
    // CHECK MERCHANT
    // =================================== //
    public function checkMerchant($merchant)
    {
        $result = [];

        // UNTUK MERCHANT SOCCER ACADEMIA
        if ($merchant === "1c68ff26b2b45d6d37eb58a70a89d1e5") {
            $privateKey    = env('SOCCER_RSA_PRIVATE_KEY');
            $clientId      = env('SOCCER_CLIENT_ID');
            $mid           = env('SOCCER_MID');
            $clientSeccret = env('SOCCER_CLIENT_SECRET');
            // $signaturKey = env('SOCCER_SIGNATURE_KEY');

            $result = [
                'private_key'   => $privateKey,
                'client_id'     => $clientId,
                'mid'           => $mid,
                'client_secret' => $clientSeccret
                // 'signatur_key' => $signaturKey,
            ];
        } else if ($merchant === "6899b9309d62ddf1a4f381e1f2b93957") {
            // UNTUK MERCHANT E-KARCIS
            $privateKey    = env('EKARCIS_RSA_PRIVATE_KEY');
            $clientId      = env('EKARCIS_CLIENT_ID');
            $mid           = env('EKARCIS_MID');
            $clientSeccret = env('EKARCIS_CLIENT_SECRET');
            // $signaturKey = env('EKARCIS_SIGNATURE_KEY');

            $result = [
                'private_key'   => $privateKey,
                'client_id'     => $clientId,
                'mid'           => $mid,
                'client_secret' => $clientSeccret
                // 'signatur_key' => $signaturKey,
            ];
        }

        return $result;
    }

    // =================================== //
    // CREATE RSA (Rivest Shamir Adleman)
    // =================================== //
    public function createRSA($merchantName, $xTimestamp = null)
    {
        // UNTUK MERCHANT SOCCER ACADEMIA
        if ($merchantName === "1c68ff26b2b45d6d37eb58a70a89d1e5") {
            $privatekey = env('SOCCER_RSA_PRIVATE_KEY');
            $clientId   = env('SOCCER_CLIENT_ID');
        } else if ($merchantName === "6899b9309d62ddf1a4f381e1f2b93957") {
            // UNTUK MERCHANT E-KARCIS
            $privatekey = env('EKARCIS_RSA_PRIVATE_KEY');
            $clientId   = env('EKARCIS_CLIENT_ID');
        } else {
            return false;
        }

        $privateKeyId = openssl_pkey_get_private($privatekey);

        // GENERATE TIMESTAMP FOR X-TIMESTAMP HEADER or USE NEW TIMESTAMP
        $timestamp = $xTimestamp == null ? self::generateTimestamp() : $xTimestamp;

        openssl_sign($clientId . "|" . $timestamp, $signature, $privateKeyId, 'RSA-SHA256');

        $base64Str = base64_encode($signature);

        return [
            'x-signature' => $base64Str,
            'x-timestamp' => $timestamp
        ];
    }

    // ================================= //
    // CREATE SIGNATURE SERVICE
    // ================================= //
    public function createSignatureService($httpMethod, $endpointUrl, $accessToken, $requestBody, $timestamp, $clientSecret)
    {
        // return $requestBody;
        //        <HTTP METHOD> + ”:” + <RELATIVE PATH URL> + “:“ + <TOKEN> + “:“ + LowerCase(HexEncode(SHA-256(Minify(<HTTP BODY>)))) + “:“ + <X-TIMESTAMP>
        // $httpMethod  = "POST";
        // $endpointUrl = "/merchant-service/snap/v1.0/debit/payment-host-to-host";
        // $accessToken = "eyJhbGciOiJSUzI1NiIsInR5cCIgOiAiSldUIiwia2lkIiA6ICI1QjhXRGtYSzVBMWpyeFVrckMyWnB4NFN4XzVBRUlhMVpjM1NsOVZobUtJIn0.eyJleHAiOjE3MTIyNDYwMDEsImlhdCI6MTcxMjI0NTcwMSwianRpIjoiMmYyMmYxYmItMTRiYi00Zjc5LTg1YmMtZTkxMDM5YWZmOTliIiwiaXNzIjoiaHR0cHM6Ly9rZXljbG9hay11YXQuYXN0cmFwYXkuY29tL2F1dGgvcmVhbG1zL2FzdHJhcGF5LWJ1c2luZXNzIiwiYXVkIjoiYWNjb3VudCIsInN1YiI6ImE2YjVhYWYwLTBiOWItNDUzZi05Yjk0LTUyYmU4MjQyZThlMyIsInR5cCI6IkJlYXJlciIsImF6cCI6IjQxN2I4MzRiLTllZjEtNGE4NS1iYzBmLWMwYjY1MjY4N2U4ZiIsImFjciI6IjEiLCJyZWFsbV9hY2Nlc3MiOnsicm9sZXMiOlsiZGVmYXVsdC1yb2xlcy1hc3RyYXBheS1idXNpbmVzcyIsIm9mZmxpbmVfYWNjZXNzIiwidW1hX2F1dGhvcml6YXRpb24iXX0sInJlc291cmNlX2FjY2VzcyI6eyJhY2NvdW50Ijp7InJvbGVzIjpbIm1hbmFnZS1hY2NvdW50IiwibWFuYWdlLWFjY291bnQtbGlua3MiLCJ2aWV3LXByb2ZpbGUiXX19LCJzY29wZSI6InByb2ZpbGUgZW1haWwiLCJjbGllbnRIb3N0IjoiMzQuMTAxLjIxNi4xNjgiLCJlbWFpbF92ZXJpZmllZCI6ZmFsc2UsImNsaWVudElkIjoiNDE3YjgzNGItOWVmMS00YTg1LWJjMGYtYzBiNjUyNjg3ZThmIiwicHJlZmVycmVkX3VzZXJuYW1lIjoic2VydmljZS1hY2NvdW50LTQxN2I4MzRiLTllZjEtNGE4NS1iYzBmLWMwYjY1MjY4N2U4ZiIsImNsaWVudEFkZHJlc3MiOiIzNC4xMDEuMjE2LjE2OCJ9.CSeCCwE3BJrSJsTKwkqL6WeLkqnk_Vw6t-UyNIgH8TGGbqQZPM4shNKQCP-Kb_ov9HxEW-OHtLK3mgprFuhm1xo7ZpsPyVjwepj6QXfxBVMK2XhznaEl5Tq8YOGETvEj9mDCFznNf2kWOf8Fw-GtGtvSyRhlL0L0D-siennNdFIzSkDCGgGGVGtROaesO1VPDGgKdQoaiTdlsDGUSMNkKqPRe2t4SjP3dLMg575v2BosXAgUOuRvfH9UH08ifZ5li-qYKzNomRwFUjY_Tui8s3SAkvhxPNC3jzAf3VANb886rwbAZN4sfX67DTsTUF8TAgCcLXVVI31xlKKklqUxww";

        // $requestBody = '{
        //     "partnerReferenceNo": "TRX301222140301009",
        //     "merchantId": "784bb76a-24da-4164-bcaa-8a8f569da1a7",
        //     "amount": {
        //         "value": "10000.00",
        //         "currency": "IDR"
        //     },
        //     "additionalInfo": {
        //         "description": "Buy Starbucks"
        //     }
        // }';

        // $timestamp  = "2024-03-27T08:06:31+07:00";
        $minifyBody           = self::minifyBody($requestBody);
        $hexEncodedMinifyBody = hash('sha256', $minifyBody);

        $stringToSignature = implode(':', [$httpMethod, $endpointUrl, $accessToken, $hexEncodedMinifyBody, $timestamp]);

        return self::generateSignature($clientSecret, $stringToSignature);
    }

    // ================================ //
    // GENERATE ACCESS TOKEN B2B BY EC
    // ================================ //
    public function generateAccessToken($ec)
    {
        // CREATE RSA
        $result = self::createRSA($ec);
        if (!$result) {
            return ResponseFormatter::error("EC Not Found", 404, 404);
        }

        // CHECK MERCHENT SOCCER ACADEMIA / E-KARCIS
        $checkMerchant = self::checkMerchant($ec);
        if (empty($checkMerchant)) {
            return ResponseFormatter::error("EC Not Found", 404, 404);
        }

        // RETRIVE DATA FOR CHECK MARCHENT
        $xClientKey = $checkMerchant['client_id'];

        // GENERATE PAYLOAD FOR ACCESS TOKEN B2B
        $xSignature = $result['x-signature'];
        $xTimestamp = $result['x-timestamp'];
        $url        = env('SANDBOX') . "/snap-service/snap/v1.0/access-token/b2b";
        $headers    = array(
            'Content-Type: application/json',
            'x-client-key:' . $xClientKey,
            'x-timestamp:' . $xTimestamp,
            'x-signature:' . $xSignature
        );

        $body = array(
            "grantType" => "client_credentials",
        );
        $body = json_encode($body);

        // SEND API ACCESS TOKEN B2B TO ASTRAPAY
        $responseToken = json_decode(self::makeCurlRequest($url, "POST", $headers, $body), true);
        if ($responseToken['responseCode'] !== "2007300") {
            return $responseToken;
        }

        return [
            "response"      => $responseToken,
            "timestamp"     => $xTimestamp,
            "client_id"     => $xClientKey,
            "access_token"  => $responseToken['accessToken'],
            "merchant_id"   => $checkMerchant['mid'],
            "client_secret" => $checkMerchant['client_secret'],
            "signature"     => $xSignature
        ];
    }

    // ======================================== //
    // GENERATE ACCESS TOKEN B2B FOR ASTRA PAY
    // ======================================= //
    public function generateAccessTokenforAstrapay($ec, $xTimestamp)
    {
        // CREATE RSA
        $result = self::createRSA($ec, $xTimestamp);
        if (!$result) {
            return ResponseFormatter::error("EC Not Found", 404, 404);
        }

        // CHECK MERCHENT SOCCER ACADEMIA / E-KARCIS
        $checkMerchant = self::checkMerchant($ec);
        if (empty($checkMerchant)) {
            return ResponseFormatter::error("EC Not Found", 404, 404);
        }

        // RETRIVE DATA FOR CHECK MARCHENT
        $xClientKey = $checkMerchant['client_id'];

        // GENERATE PAYLOAD FOR ACCESS TOKEN B2B
        $xSignature = $result['x-signature'];
        $xTimestamp = $result['x-timestamp'];
        $url        = env('SANDBOX') . "/snap-service/snap/v1.0/access-token/b2b";
        $headers    = array(
            'Content-Type: application/json',
            'x-client-key:' . $xClientKey,
            'x-timestamp:' . $xTimestamp,
            'x-signature:' . $xSignature
        );

        $body = array(
            "grantType" => "client_credentials",
        );
        $body = json_encode($body);

        // SEND API ACCESS TOKEN B2B TO ASTRAPAY
        $responseToken = json_decode(self::makeCurlRequest($url, "POST", $headers, $body), true);
        if ($responseToken['responseCode'] !== "2007300") {
            return $responseToken;
        }

        // return $responseToken['accessToken'];
        return [
            "response"     => $responseToken,
            "access_token" => $responseToken['accessToken'],
        ];
    }

    // ================================ //
    // CHECK STATUS PAYMENT H2H
    // ================================ //
    public function checkStatusPayment($harga, $trxReferenceNo)
    {
        // GENERATE ACCESS TOKEN
        $resultB2B = self::generateAccessToken("1c68ff26b2b45d6d37eb58a70a89d1e5");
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
        $signatureService = self::createSignatureService("POST", $endpointUrl, $resultB2B['access_token'], $requestBodyJson, $resultB2B['timestamp'], $resultB2B['client_secret']);

        // PAYLOAD FOR HIT API STATUS PAYMENT HOST TO HOST
        $externalId = (string)self::generateUniqueNumeric();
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
        return json_decode(self::makeCurlRequest($url, "POST", $headers, $body), true);
    }

    // ================================ //
    public function statusPaymentH2H($ec = null, $harga, $trxReferenceNo, $astrapayTrxId)
    {
        $ec                  = isset($ec) ? $ec : "1c68ff26b2b45d6d37eb58a70a89d1e5";
        $originalReferenceNo = $astrapayTrxId == null ? "" : $astrapayTrxId;

        // GENERATE ACCESS TOKEN
        $resultB2B = self::generateAccessToken($ec);
        if (!isset($resultB2B['access_token'])) {
            return $resultB2B;
        }

        // GENERATE PAYLOAD SIGNATUR SERVICE
        $endpointUrl = "/merchant-service/snap/v1.0/debit/status";

        $requestBody = [
            "originalPartnerReferenceNo" => $trxReferenceNo,      // ID transaksi dari Merchant/Partner (Merchant/Partner Transaction ID)
            "originalReferenceNo"        => $originalReferenceNo, // ID transaksi dari AstraPay
            "serviceCode"                => "54",
            "amount"                     => [
                "value"                  => $harga,
                "currency"               => "IDR"
            ]
        ];
        $requestBodyJson = json_encode($requestBody);

        // CREATE SIGNATURE SERVICE
        $signatureService = self::createSignatureService("POST", $endpointUrl, $resultB2B['access_token'], $requestBodyJson, $resultB2B['timestamp'], $resultB2B['client_secret']);

        // PAYLOAD FOR HIT API STATUS PAYMENT HOST TO HOST
        $externalId = (string)self::generateUniqueNumeric();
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
            "originalReferenceNo"        => $originalReferenceNo,
            "serviceCode"                => "54",
            "amount"                     => [
                "value"                  => $harga,
                "currency"               => "IDR"
            ],
        ];
        $body = json_encode($body);

        // SEND API STATUS PAYMENT H2H
        return json_decode(self::makeCurlRequest($url, "POST", $headers, $body), true);
    }


    // ================================================= //
    //            PRIVATE FUNCTION START                 
    // ================================================= //

    // ==================================== //
    // PRIVATE FUNCTION GENERATE TIMESTAMP
    // ==================================== //
    private static function generateTimestamp()
    {
        // Set zona waktu menjadi Asia/Jakarta
        date_default_timezone_set('Asia/Jakarta');

        // Mendapatkan waktu saat ini dalam format yang diinginkan
        return date('Y-m-d\TH:i:sP');
    }


    // ================================= //
    // PRIVATE FUNCTION MINIFY BODY
    // ================================= //
    private static function minifyBody($input)
    {
        $jsonObject = json_decode($input);
        return json_encode($jsonObject);
    }


    // ================================= //
    // PRIVATE FUNCTION GENERATE SIGNATURE
    // ================================= //
    private static function generateSignature($secret, $input)
    {
        $hash = hash_hmac('sha512', $input, $secret, true);
        return base64_encode($hash);
    }
}
