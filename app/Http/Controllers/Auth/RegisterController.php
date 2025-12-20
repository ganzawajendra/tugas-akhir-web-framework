<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function index(){
        return view('auth.register');
    }

    public function register(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'learning_path' => 'required|in:Front-End Web & Back-End,React & Back-End,Machine Learning',
        ]);
        $newUser = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'user',
            'learning_path' => $request->learning_path,
            'email_verified_at' => now(),
        ]);
        Auth::login($newUser);
        return redirect()->route('student.dashboard');
    }
}
