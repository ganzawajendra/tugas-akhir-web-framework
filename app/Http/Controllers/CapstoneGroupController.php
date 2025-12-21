<?php

namespace App\Http\Controllers;

use App\Models\CapstoneGroup;
use App\Models\UseCase;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CapstoneGroupController extends Controller
{
    public function student()
    {
        $user = auth()->user();
        $iDgroup = $user->capstone_group_id;
        $group = CapstoneGroup::with(['members', 'leader'])->find($iDgroup);
        return view('capstoneGroup.student', compact('group'));
    }

    public function admin(){
        $allGroups = CapstoneGroup::all();
        return view('capstoneGroup.admin', compact('allGroups'));
    }

    public function addGroup()
    {
        $useCases = UseCase::where('isActive', true)->get();
        $availableUsers = User::whereNull('capstone_group_id')->where('id', '!=', auth()->id())->where('role', 'student')->get(['id', 'email', 'name']);
        return view('capstoneGroup.add-group', compact('useCases', 'availableUsers'));
    }

    public function editCapstoneGroup($id){
        $group = CapstoneGroup::with(['leader', 'members'])->findOrFail($id);
        $useCases = UseCase::where('isActive', true)->get();

        return view('capstoneGroup.update', compact('group', 'useCases'));
    }

    public function updateCapstoneGroup(Request $request, $id){
        $group = CapstoneGroup::findOrFail($id);

        $request->validate([
            'status' => 'required|in:approved,rejected',
        ], [
            'status.in' => 'Status harus "approved" atau "rejected".',
        ]);

        $group->update([
            'status' => $request->status,
        ]);
        return redirect()->route('admin.manage-capstone-groups')->with('success', "Status kelompok {$group->group_name} berhasil diperbarui.");
    }

    public function store(Request $request)
    {
        $request->validate([
            'group-name' => 'required|string|max:255',
            'useCaseId' => 'required|exists:use_cases,id',
            'member1' => 'nullable|email|exists:users,email',
            'member2' => 'nullable|email|exists:users,email',
        ], [
            'group-name.unique' => 'Nama kelompok sudah digunakan.',
            'member1.exists'    => 'Email anggota 1 tidak ditemukan.',
            'member2.exists'    => 'Email anggota 2 tidak ditemukan.',
        ]);

        return DB::transaction(function () use ($request) {
            $leader = User::find(Auth::id());
            if ($leader->capstone_group_id) {
                return redirect()->back()->withErrors(['You are already in a capstone group.']);
            }

            $newGroup = CapstoneGroup::create([
                'group_name' => $request->input('group-name'),
                'useCaseId' => $request->useCaseId,
                'leaderId' => $leader->id,
                'status' => 'pending',
                'submittedAt' => now()
            ]);

            $leader->update(['capstone_group_id' => $newGroup->id]);
            $emails = array_filter([
                $request->input('member1'),
                $request->input('member2'),
            ]);

            foreach ($emails as $email) {
                $member = User::where('email', $email)->first();

                if ($member) {
                    // Pastikan anggota bukan leader itu sendiri
                    if ($member->id === $leader->id) {
                        continue;
                    }

                    // Cek apakah anggota sudah punya kelompok lain
                    if (!is_null($member->capstone_group_id)) {
                        // Jika ada satu anggota yang sudah punya kelompok, batalkan semua (Rollback)
                        throw new \Exception("User dengan email {$email} sudah memiliki kelompok lain.");
                    }

                    // Update kolom di tabel users
                    $member->update(['capstone_group_id' => $newGroup->id]);
                }
            }

            return redirect()->route('student.capstone-group')->with('success', 'Capstone group created successfully and is pending approval.');
        });
    }
}
