<?php

namespace App\Http\Controllers;

use App\Models\Tim;
use Illuminate\Http\Request;
use Exception;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{


    // ============================== //
    // FUNCTION VIEW LOGIN
    // ============================== //
    public function indexLogin()
    {
        try {
            return view('auth.login');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION VIEW REGISTER
    // ============================== //
    public function indexRegister()
    {
        try {
            return view('auth.register');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION LOGIN
    // ============================== //
    public function login(Request $request)
    {
        try {
            // VALIDATION
            $credentials = $request->validate([
                'email'    => 'required|email',
                'password' => 'required'
            ]);


            if (Auth::attempt($credentials)) {
                $user = User::getFullData($request->email);
                if (!$user) {
                    return back()->with('error', 'Something Wrong');
                }
                // VALIDATE PASSWORD
                if (!Hash::check($request->password, $user->password)) {
                    return back()->with('error', 'Email atau password salah');
                }
                session()->put('user', $user);
                return redirect(route('dashboard.index'));
            }

            return back()->with('error', 'email atau password salah!');
        } catch (Exception $error) {
            return back()->with('error', $error->getMessage());
        }
    }


    // ============================== //
    // FUNCTION REGISTER
    // ============================== //
    public function register(Request $request)
    {
        try {
            //RULES
            $rules = [
                'nama'     => 'required|unique:users,nama',
                'no_hp'    => 'required',
                'email'    => 'required|email|unique:users,email',
                'username' => 'required|unique:users,username',
                'password' => 'required|min:6',
            ];

            if ($request->file('foto')) {
                $rules['foto'] = 'image';
            }

            // VALIDATION
            $dataUser = $request->validate($rules);

            // DNS VALIDATION
            $emailDomain = substr(strrchr($request->email, "@"), 1);
            if (empty($emailDomain) || !checkdnsrr($emailDomain, "MX")) {
                return back()->with('error', 'Email domain tidak valid atau tidak aktif');
            }

            // CHECK IF EMAIL ALREADY EXISTS
            $existingEmail = User::where('email', $request->email)->exists();
            if ($existingEmail) {
                return back()->with('error', 'Email sudah terdaftar');
            }

            // CHECK IF USERNAME ALREADY EXISTS
            $existingUsername = User::where('username', $request->username)->exists();
            if ($existingUsername) {
                return back()->with('error', 'Username sudah terdaftar');
            }

            // CHECK IF NAME ALREADY EXISTS
            $existingName = User::where('nama', $request->nama)->exists();
            if ($existingName) {
                return back()->with('error', 'Nama sudah terdaftar');
            }

            $dataUser['password'] = Hash::make($request->password);
            $dataUser['encrypt']  = $this->helper->generateSlug();
            $dataUser['role_id']  = 3;

            // MAKE DIRECTORY
            if ($request->file('foto')) {
                Storage::makeDirectory('public/assets/user/' . $dataUser['encrypt'] . '/');
                $dataUser['foto'] = $request->file('foto')->store('assets/user/' . $dataUser['encrypt'] . '/', 'public');
            } else {
                $dataUser['foto'] = 'default.png';
            }

            // CREATE DATA USER TO DATABASE
            $user = User::create($dataUser);

            //RULES TIM DATA
            $rules = [];

            $rules = [
                'nama_tim' => 'required|string|max:255',
                'alamat'   => 'required|string|max:255',
            ];

            if ($request->file('stadion')) {
                $rules['stadion'] = 'required';
            }
            // VALIDATION TIM DATA
            $dataTim                    = $request->validate($rules);
            $dataTim['tahun_didirikan'] = 0;
            $dataTim['pelatih']         = '';
            $dataTim['kapten_tim']      = '';
            $dataTim['about']           = '';
            $dataTim['user_id']         = $user->id;

            // MAKE DIRECTORY
            if ($request->file('logo')) {
                Storage::makeDirectory('public/assets/tim/' . $user->id);
                $dataTim['logo'] = $request->file('logo')->store('assets/tim/' . $user->id, 'public');
            } else {
                $dataTim['logo'] = 'default.png';
            }

            // CREATE DATA TIM TO DATABASE
            Tim::create($dataTim);

            return redirect()->route('login')->with('success', 'Data berhasil ditambahkan');
        } catch (Exception $error) {
            return back()->with('error', $error->getMessage());
        }
    }


    // ============================== //
    // FUNCTION LOGOUT
    // ============================== //
    function logout()
    {
        session()->forget('user');
        Auth::logout();
        return redirect('/');
    }
}
