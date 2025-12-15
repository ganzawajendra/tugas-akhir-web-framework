<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index(){
        return view('auth.login');
    }

    public function login(Request $request){
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6'
        ]);

        if(Auth::attempt($request->only('email', 'password'), $request->remember)){

        $request->session()->regenerate();

        if(Auth::user()->role == 'admin'){
            // Redirect ke Admin Dashboard
            return redirect()->route('admin.dashboard');
        }

        // Redirect ke Student Dashboard
        return redirect()->route('student.dashboard');
    }

        return back()->with('failed', 'Login gagal! Silakan periksa kembali email dan kata sandi Anda.');
    }
}
