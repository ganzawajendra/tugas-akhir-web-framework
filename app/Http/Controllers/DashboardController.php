<?php

namespace App\Http\Controllers;

use App\Models\CapstoneGroup;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function admin(){
        $totalStudent = User::where('role', 'user')->count();
        $totalGroup = CapstoneGroup::count();
        return view('dashboard.admin', compact('totalStudent', 'totalGroup'));
    }

    public function student(){
        $user = auth()->user();
        $iDgroup = $user->capstone_group_id;
        $group = CapstoneGroup::find($iDgroup);
        return view('dashboard.student', compact('iDgroup', 'group'));
    }

    public function manageUsers(){
        $users = User::with('capstoneGroup')->get();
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
