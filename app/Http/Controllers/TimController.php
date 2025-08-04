<?php

namespace App\Http\Controllers;

use App\Models\Pemain;
use App\Models\Posisi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Tim;
use App\Models\TransactionManual;
use App\Models\Turnamen;
use Exception;
use Illuminate\Support\Facades\Hash;

class TimController extends Controller
{


    // ============================== //
    // FUNCTION INDEX
    // ============================== //
    public function index()
    {
        try {
            $user = auth()->user();
            if ($user->role_id == 3) {
                $tim = Tim::getTim($user->id, $user->role_id);
                return view('backend.tim.index_two', [
                    'title' => 'Tim',
                    'tim' => $tim
                ]);
            } else {
                $tim = Tim::select('id', 'nama_tim', 'logo')->get();
                return view('backend.tim.index', [
                    'title' => 'Tim',
                    'tim'   => $tim
                ]);
            }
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
            return back()->with('error', "page not found");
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
            // VALIDATE
            $request->validate([
                'nama_tim'        => 'required|string|max:255',
                'alamat'          => 'required|string|max:255',
                'tahun_didirikan' => 'required|integer',
                'stadion'         => 'required|string|max:255',
                'pelatih'         => 'required|string|max:255',
                'kapten_tim'      => 'required|string|max:255',
                'about'           => 'required|string',
            ]);

            $data = $request->all();
            // MAKE DIRECTORY
            Storage::makeDirectory('public/assets/tim/' . $data['user_id']);
            $data['logo'] = $request->file('logo')->store('assets/tim/' . $data['user_id'], 'public');

            // LIST FOTO TIM OPSIONAL
            $data['foto_media_officer']   = $request->file('foto_media_officer') ? $request->file('foto_media_officer')->store('assets/tim/' . $data['user_id'], 'public') : null;
            $data['foto_observers']       = $request->file('foto_observers') ? $request->file('foto_observers')->store('assets/tim/' . $data['user_id'], 'public') : null;
            $data['foto_analyst']         = $request->file('foto_analyst') ? $request->file('foto_analyst')->store('assets/tim/' . $data['user_id'], 'public') : null;
            $data['foto_manager_tim']     = $request->file('foto_manager_tim') ? $request->file('foto_manager_tim')->store('assets/tim/' . $data['user_id'], 'public') : null;
            $data['foto_kit_man']         = $request->file('foto_kit_man') ? $request->file('foto_kit_man')->store('assets/tim/' . $data['user_id'], 'public') : null;
            $data['foto_pelatih']         = $request->file('foto_pelatih') ? $request->file('foto_pelatih')->store('assets/tim/' . $data['user_id'], 'public') : null;
            $data['foto_asisten_pelatih'] = $request->file('foto_asisten_pelatih') ? $request->file('foto_asisten_pelatih')->store('assets/tim/' . $data['user_id'], 'public') : null;
            $data['foto_messeur']         = $request->file('foto_messeur') ? $request->file('foto_messeur')->store('assets/tim/' . $data['user_id'], 'public') : null;
            $data['foto_kapten_tim']      = $request->file('foto_kapten_tim') ? $request->file('foto_kapten_tim')->store('assets/tim/' . $data['user_id'], 'public') : null;

            // CREATE DATA TIM TO DATABASE
            Tim::create($data);

            return redirect()->route('tim.index')->with('success', 'Data berhasil ditambahkan');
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
            $tim        = Tim::getFullData($id);
            return view('backend.tim.edit', [
                'title'     => 'Tim',
                'tim'       => $tim,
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
            // VALIDATE
            $request->validate([
                'nama_tim'        => 'required|string|max:255',
                'alamat'          => 'required|string|max:255',
                'tahun_didirikan' => 'required',
                'stadion'         => 'required|string|max:255',
                'pelatih'         => 'required|string|max:255',
                'kapten_tim'      => 'required|string|max:255',
                'about'           => 'required|string',
            ]);

            $data = $request->all();
            $tim  = Tim::FindOrFail($id);

            // CHECK IF FILE EXISTS LOGO
            if ($request->file('logo')) {
                if ($tim->logo && file_exists(storage_path('app/public/' . $tim->logo))) {
                    Storage::delete('public/' . $tim->logo);
                }
                $data['logo'] = $request->file('logo')->store('assets/tim/' . $tim->user_id, 'public');
            }

            // CHECK IF FILE EXISTS FOTO TIM OPSIONAL
            $dataFoto = ['foto_media_officer', 'foto_observers', 'foto_analyst', 'foto_manager_tim', 'foto_kit_man', 'foto_pelatih', 'foto_asisten_pelatih', 'foto_messeur', 'foto_kapten_tim'];
            foreach ($dataFoto as $value) {
                if ($request->file($value)) {
                    if ($tim->$value && file_exists(storage_path('app/public/' . $tim->$value))) {
                        Storage::delete('public/' . $tim->$value);
                    }
                    $data[$value] = $request->file($value)->store('assets/tim/' . $tim->user_id, 'public');
                }
            }

            // UPDATE DATA TIM TO DATABASE
            $tim->update($data);
            return redirect()->route('tim.show', ['tim' => $id])->with('success', 'Data berhasil diubah');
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
            $tim = Tim::findOrFail($id);

            // DELETE FOTOS AND LOGO TIM IF EXISTS
            $dataFoto = ['logo', 'foto_media_officer', 'foto_observers', 'foto_analyst', 'foto_manager_tim', 'foto_kit_man', 'foto_pelatih', 'foto_asisten_pelatih', 'foto_messeur', 'foto_kapten_tim'];
            foreach ($dataFoto as $value) {
                $path = $tim->{$value};
                if ($path && file_exists(storage_path('app/public/' . $path))) {
                    Storage::delete('public/' . $path);
                }
            }

            // DELETE DATA TIM FROM DATABASE
            $tim->delete();
            return redirect()->route('tim.index')->with('success', 'Data berhasil dihapus');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION SHOW (FOR FRONTEND)
    // ============================== //
    public function show(Request $request, $id)
    {
        try {
            // Ambil data tim dari database lokal
            $tim = Tim::getFullData($id);
            $turnamen = TransactionManual::with(['turnamen'])->where('tim_id', $id)->first();
            $posisi = Posisi::get(); // Ambil semua data Posisi
            $ageGroups = ['senior', 'u23', 'u21', 'u18', 'u16', 'u14', 'u12', 'u10', 'u8'];
            $pemainByAgeGroup = [];
            $tabColumn = [
                "all-player" => (object)[
                    "label" => "All Player", 
                    "class" => "active",
                    "tabContentClass" => "active show",
                ],
                "senior" => (object)[
                    "label" => "Senior", 
                    "class" => "",
                    "tabContentClass" => "",
                ],
                "u23" => (object)[
                    "label" => "U-23", 
                    "class" => "",
                    "tabContentClass" => "",
                ],
                "u21" => (object)[
                    "label" => "U-21", 
                    "class" => "",
                    "tabContentClass" => "",
                ],
                "u18" => (object)[
                    "label" => "U-18", 
                    "class" => "",
                    "tabContentClass" => "",
                ],
                "u16" => (object)[
                    "label" => "U-16", 
                    "class" => "",
                    "tabContentClass" => "",
                ],
                "u14" => (object)[
                    "label" => "U-14", 
                    "class" => "",
                    "tabContentClass" => "",
                ],
                "u12" => (object)[
                    "label" => "U-12", 
                    "class" => "",
                    "tabContentClass" => "",
                ],
                "u10" => (object)[
                    "label" => "U-10", 
                    "class" => "",
                    "tabContentClass" => "",
                ],
                "u8" => (object)[
                    "label" => "U-8", 
                    "class" => "",
                    "tabContentClass" => "",
                ],
        
            ];
            foreach ($ageGroups as $ageGroup) {
                $pemainByAgeGroup[$ageGroup] = $tim->pemain->filter(function ($pemain) use ($ageGroup) {
                    return $pemain->age_groups === $ageGroup;
                });
            }
            // Jika ada permintaan sinkronisasi
            // if ($request->has('sync')) {
            //     return $this->syncTeamDataFromApi($tim, $id);
            // }

            if ($request->has('find')) {
                return $this->find($tim, $id);
            }

            // Jika tidak ada sinkronisasi, hanya tampilkan data
            return view('backend.tim.detail', [
                'title'                => 'Tim',
                'tim'                  => $tim,
                'turnamen'             => $turnamen,
                'posisi'               => $posisi,
                'tabColumn'            => $tabColumn,
                'pemainByAgeGroup'     => $pemainByAgeGroup,
            ]);
        } catch (Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION FIND 
    // ============================== //
    public function find($tim)
    {
        try {
            // Mengambil ID YooScout tim
            $yooscoutId = $tim->yooscout_id;

            // Cek apakah ID YooScout tersedia
            if (!$yooscoutId) {
                return back()->with('error', 'ID YooScout tidak tersedia.');
            }

            // Endpoint API menggunakan BASE_URL_API dari .env
            $endpoint = env('BASE_URL_API') . '/api/services/user';

            // Menyiapkan header untuk request
            $headers = [
                'Content-Type: application/json',
                'API-KEY: ' . env('API_KEY')  // Pastikan API-KEY ada di .env
            ];

            // Data yang akan dikirimkan dalam body
            $body = [
                'id' => $yooscoutId,
                'grantType' => 'client_credentials' // Menambahkan grantType sesuai dengan yang diperlukan
            ];

            // Melakukan request ke API menggunakan helper cURL
            $response = $this->helper->makeCurlRequestz($endpoint, 'POST', $headers, json_encode($body));

            // Memeriksa apakah ID akun ditemukan dalam respons API
            if (isset($response['response']['_id']) && !empty($response['response']['_id'])) {
                // Jika ID ditemukan di API
                return back()->with('success', 'ID akun ditemukan');
            } else {
                // Jika ID tidak ditemukan di API
                // $errorResponse = isset($response['response']) ? json_encode($response['response']) : 'No response data';
                // return back()->with('error', 'ID akun tidak ditemukan Respons API: ' . $errorResponse);
                return back()->with('error', 'ID akun tidak ditemukan');
            }
        } catch (Exception $e) {
            // Menangani kesalahan umum dalam proses sinkronisasi
            return back()->with('error', 'Terjadi kesalahan saat proses sinkronisasi. Detail: ' . $e->getMessage());
        }
    }
    // public function syncTeamDataFromApi($tim)
    // {
    //     try {
    //         // Mengambil ID YooScout tim
    //         $yooscoutId = $tim->yooscout_id;

    //         // Cek apakah ID YooScout tersedia
    //         if (!$yooscoutId) {
    //             return back()->with('error', 'ID YooScout tidak tersedia.');
    //         }

    //         // Endpoint API menggunakan BASE_URL_API dari .env
    //         $endpoint = env('BASE_URL_API') . '/api/services/user';

    //         // Menyiapkan header untuk request
    //         $headers = [
    //             'Content-Type: application/json',
    //             'API-KEY: ' . env('API_KEY')  // Pastikan API-KEY ada di .env
    //         ];

    //         // Data yang akan dikirimkan dalam body
    //         $body = [
    //             'id' => $yooscoutId,
    //             'grantType' => 'client_credentials' // Menambahkan grantType sesuai dengan yang diperlukan
    //         ];

    //         // Melakukan request ke API menggunakan helper cURL
    //         $response = $this->helper->makeCurlRequestz($endpoint, 'POST', $headers, json_encode($body));

    //         // Memeriksa apakah ID akun ditemukan dalam respons API
    //         if (isset($response['response']['_id']) && !empty($response['response']['_id'])) {
    //             // Jika ID ditemukan di API
    //             return back()->with('success', 'ID akun ditemukan di API.');
    //         } else {
    //             // Jika ID tidak ditemukan di API
    //             $errorResponse = isset($response['response']) ? json_encode($response['response']) : 'No response data';
    //             return back()->with('error', 'ID akun tidak ditemukan di API. Respons API: ' . $errorResponse);
    //         }
    //     } catch (Exception $e) {
    //         // Menangani kesalahan umum dalam proses sinkronisasi
    //         return back()->with('error', 'Terjadi kesalahan saat proses sinkronisasi' . $e->getMessage());
    //     }
    // }

    // ============================== //
    // FUNCTION SYNC 
    // ============================== //
    public function sync(Request $request, $id)
    {
        try {
            // Cari tim berdasarkan ID
            $tim = Tim::findOrFail($id);

            // Ambil ID YooScout tim
            $yooscoutId = $tim->yooscout_id;

            // Cek apakah ID YooScout tersedia
            if (!$yooscoutId) {
                return back()->with('error', 'Yooscout id not found.');
            }

            // Endpoint API menggunakan BASE_URL_API dari .env
            $endpoint = env('BASE_URL_API') . '/api/services/user';

            // Menyiapkan header untuk request
            $headers = [
                'Content-Type: application/json',
                'API-KEY: ' . env('API_KEY')
            ];

            // Data yang akan dikirimkan dalam body
            $body = [
                'id' => $yooscoutId,
                'grantType' => 'client_credentials'
            ];

            // Melakukan request ke API menggunakan helper cURL
            $response = $this->helper->makeCurlRequestz($endpoint, 'POST', $headers, json_encode($body));

            if (isset($response['response']['_id']) && !empty($response['response']['_id']) && $response['response']['_id'] == $yooscoutId) {
                $apiData = $response['response'];

                $tim->update([
                    'nama_tim' => $apiData['account_information']['name'] ?? $tim->nama_tim,
                    'alamat' => $apiData['account_information']['address'] ?? $tim->alamat,
                    'about' => $apiData['account_information']['summary'] ?? $tim->about,
                    'logo' => $apiData['avatar'] ?? $tim->logo,
                ]);

                if (isset($apiData['player_groups']) && !empty($apiData['player_groups'])) {
                    $bulkInsertData = [];

                    foreach ($apiData['player_groups'] as $players) {
                        foreach ($players as $playerData) {
                            $bulkInsertData[] = [
                                'tim_id' => $tim->id,
                                'nama_lengkap' => $playerData['account_information']['name'] ?? '',
                                'email' => $playerData['email'] ?? '',
                                'no_hp' => $playerData['account_information']['contact_phone'] ?? '',
                                'description' => $playerData['account_information']['summary'] ?? '',
                                'jenis_kelamin' => $playerData['account_information']['gender'] ?? '',
                                'kota_lahir' => $playerData['account_information']['place_of_birth'] ?? '',
                                'negara_lahir' => $playerData['account_information']['current_country'] ?? '',
                                'nama_punggung' => $playerData['account_information']['name'] ?? '',
                                'kaki_preferensi' => $playerData['account_information']['preferred_foot'] ?? '',
                                'tanggal_lahir' => !empty($playerData['account_information']['date_of_birth']) ? date('Y-m-d', strtotime($playerData['account_information']['date_of_birth'])) : '1900-01-01',
                                'posisi' => $playerData['account_information']['position'] ?? '',
                                'posisi_main' => $playerData['account_information']['position'] ?? '',
                                'kebangsaan' => $playerData['account_information']['current_country'] ?? '',
                                'no_punggung' => $playerData['account_information']['shirt_number'] ?? null,
                                'tinggi' => $playerData['account_information']['height'] ?? null,
                                'berat' => $playerData['account_information']['weight'] ?? null,
                                'id_card' => $playerData['_id'] ?? '',
                                'foto' => $playerData['avatar'] ?? null,
                                'slug' => $this->helper->generateRandomString(5),
                                'usia' => isset($playerData['account_information']['date_of_birth']) ? abs(date('Y') - (int)substr($playerData['account_information']['date_of_birth'], 0, 4)) : null,
                                'age_groups' => $playerData['account_information']['age_group'] ?? null
                            ];
                        }
                    }

                    Pemain::upsert($bulkInsertData, ['id_card'], [
                        'nama_lengkap',
                        'email',
                        'no_hp',
                        'description',
                        'jenis_kelamin',
                        'kota_lahir',
                        'negara_lahir',
                        'nama_punggung',
                        'kaki_preferensi',
                        'tanggal_lahir',
                        'posisi',
                        'posisi_main',
                        'kebangsaan',
                        'no_punggung',
                        'tinggi',
                        'berat',
                        'foto',
                        'slug',
                        'usia',
                        'age_groups'
                    ]);
                }
                return back()->with('success', 'Team and player data synced successfully.');
            }

            return back()->with('error', 'Yooscout Id not found.');
        } catch (Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION UPDATE YOOSCOUT ID
    // ============================== //
    public function updateYooscoutId(Request $request, $id)
    {
        try {
            // Validasi input Yooscout ID dan password
            $request->validate([
                'yooscout_id' => 'required|string|max:255|unique:tim,yooscout_id,' . $id,
                'password'    => 'required|string',
            ]);
            // Ambil user yang sedang login
            $user = auth()->user();

            // Verifikasi password
            if (!Hash::check($request->password, $user->password)) {
                return back()->with('error', 'Your password is incorrect, failed to update Yooscout ID')->withInput();
            }

            // Ambil data tim berdasarkan ID
            $tim = Tim::findOrFail($id);

            // Update Yooscout ID
            $tim->update([
                'yooscout_id' => $request->yooscout_id
            ]);
            return redirect()->route('tim.show', $id)->with('success', 'Yooscout ID updated successfully.');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
