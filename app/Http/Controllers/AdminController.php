<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Administrator;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function loginPage()
    {
        return view('login_page');
    }

    public function postLogin(Request $request)
    {
        $credentials = $request->only('username', 'password');

        $administrator = Administrator::where('username', $credentials['username'])->first();

        if ($administrator && Hash::check($credentials['password'], $administrator->password)) {
            // Autentikasi berhasil
            session(['admin_id' => $administrator->AdministratorID]); // Simpan ID admin di session
            return redirect()->route('admin.dashboard'); // Redirect ke halaman dashboard admin
        } else {
            // Autentikasi gagal
            return back()->withErrors(['login' => 'Username atau password salah.']);
        }
    }

    public function logout()
    {
        session()->forget('admin_id');
        return redirect('/');
    }

    public function index()
    {
        return view('admin.dashboard');
    }
}