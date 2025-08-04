<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Exception;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UsersController extends Controller
{


    // ============================== //
    // FUNCTION INDEX
    // ============================== //
    public function index()
    {
        try {
            $users = User::getUserData();
            $roles = Role::all();
            return view('backend.users.index', [
                'title' => 'Users',
                'users' => $users,
                'roles' => $roles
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
            // VALIDATION
            $request->validate([
                'nama'     => 'required',
                'email'    => 'required|email|unique:users',
                'username' => 'required|unique:users',
                'no_hp'    => 'required',
                'role_id'  => 'required|numeric',
                'password' => 'required',
                'foto'     => 'image'
            ]);

            $data             = $request->all();
            $data['password'] = Hash::make($request->password);
            $data['encrypt']  = $this->helper->generateSlug();

            // MAKE DIRECTORY
            Storage::makeDirectory('public/assets/user/' . $data['encrypt'] . '/');
            $data['foto'] = $request->file('foto')->store('assets/user/' . $data['encrypt'] . '/', 'public');

            // CREATE USER
            User::create($data);

            return redirect()->route('users.index')->with('success', 'Data berhasil ditambahkan');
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
            return back()->with('error', "page not found");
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
                'nama'     => 'required',
                'email'    => 'required|email|unique:users,email,' . $id,
                'username' => 'required|unique:users,username,' . $id,
                'no_hp'    => 'required',
                'role_id'  => 'required|numeric',
                'foto'     => 'image'
            ]);

            $data = $request->all();
            $user = User::findOrFail($id);

            // IF USER CHANGE PASSWORD
            if ($request->password) {
                if ($request->password != $request->password_confirmation) {
                    return back()->with('error', 'Password tidak sama');
                }
                $data['password'] = Hash::make($request->password);
            } else {
                unset($data['password']);
            }

            if ($request->file('foto')) {
                if ($user->foto && file_exists(storage_path('app/public/' . $user->foto))) {
                    Storage::delete('public/' . $user->foto);
                }
                $data['foto'] = $request->file('foto')->store('assets/user/' . $user->encrypt, 'public');
            }

            // UPDATE USER
            $user->update($data);

            return redirect()->route('users.index')->with('success', 'Data berhasil diubah');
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
            $user = User::findOrFail($id);

            // DELETE USER
            $user->delete();

            return redirect()->route('users.index')->with('success', 'Data berhasil dihapus');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION EDIT PROFILE
    // ============================== //
    public function profile()
    {
        try {
            $id   = auth()->user()->id;
            $user = User::findOrFail($id);

            return view('backend.profile.index', [
                'title' => 'Profile',
                'user'  => $user
            ]);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    // ============================== //
    // FUNCTION UPDATE PROFILE
    // ============================== //
    public function updateProfile(Request $request, $id)
    {
        try {
            // VALIDATION
            $request->validate([
                'nama'     => 'required',
                'email'    => 'required|email|unique:users,email,' . $id,
                'username' => 'required|unique:users,username,' . $id,
                'no_hp'    => 'required',
                'foto'     => 'image'
            ]);

            $data = $request->all();
            $user = User::findOrFail($id);

            if ($request->password) {
                $data['password'] = Hash::make($request->password);
            } else {
                unset($data['password']);
            }

            if ($request->file('foto')) {
                if ($user->foto && file_exists(storage_path('app/public/' . $user->foto))) {
                    Storage::delete('public/' . $user->foto);
                }
                $data['foto'] = $request->file('foto')->store('assets/user/' . $user->encrypt, 'public');
            }

            // UPDATE USER
            $user->update($data);

            return redirect()->route('profile')->with('success', 'Data berhasil diubah');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
