<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function admin(){

        $totalStudent = User::where('role', 'user')->count();
        return view('dashboard.admin', compact('totalStudent'));

    }

    public function student(){
        return view('dashboard.student');
    }

    public function manageUsers(){
        $users = User::all();
        return view('users.admin', compact('users'));
    }

    public function profile(){
        return view('profile.index');
    }

    public function deleteUser($id){
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.manage-users')->with('success', 'Pengguna berhasil dihapus.');
    }
}
