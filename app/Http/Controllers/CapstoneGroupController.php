<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CapstoneGroupController extends Controller
{
    public function student(){
        $user = auth()->user();
        $group = $user->capstoneGroup;
        return view('capstoneGroup.student', compact('group'));
    }
}
