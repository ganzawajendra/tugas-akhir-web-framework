@extends('dashboard')

@section('title', 'Dashboard Tim')

@section('dashboard_content')
    <div class="w-full border-b-2 border-gray-300 mb-6 pb-2">
        <h1 class="text-3xl font-medium text-gray-900">Update Capstone Group</h1>
    </div>
    <form action="{{ route('admin.update-capstone-group', $group->id ?? '') }}" method="POST" class='w-2/3'>
        @csrf
        @method('PUT')

        <div class="mb-5">
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Tim</label>
            <input type="text"
                value="{{ $group->group_name }}"
                disabled
                class="w-full border border-gray-300 rounded-lg p-2.5 bg-gray-100 text-gray-500 cursor-not-allowed">
            <p class="text-xs text-gray-400 mt-1">*Nama tim tidak dapat diubah oleh Admin</p>
        </div>

        <div class="mb-5">
            <label class="block text-sm font-medium text-gray-700 mb-1">Use Case Terpilih</label>
            <input type="text"
                value="{{ $group->useCase->title ?? 'N/A' }}"
                disabled
                class="w-full border border-gray-300 rounded-lg p-2.5 bg-gray-100 text-gray-500 cursor-not-allowed">
            <p class="text-xs text-gray-400 mt-1">*Use Case tidak dapat diubah oleh Admin</p>
        </div>

        <div class="mb-5">
            <label class="block text-sm font-medium text-gray-700 mb-2">Informasi Anggota Tim</label>
            <div class="border border-gray-200 rounded-lg overflow-hidden">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-2">Role</th>
                            <th class="px-4 py-2">Nama</th>
                            <th class="px-4 py-2">Learning Path</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        {{-- Baris Leader --}}
                        <tr class="bg-blue-50/50">
                            <td class="px-4 py-3 font-medium text-blue-700">Leader</td>
                            <td class="px-4 py-3">{{ $group->leader->name }}</td>
                            <td class="px-4 py-3">{{ $group->leader->learning_path ?? '-' }}</td>
                        </tr>

                        {{-- Baris Member --}}
                        @foreach($group->members as $member)
                            @if($member->id !== $group->leaderId)
                            <tr>
                                <td class="px-4 py-3 text-gray-500">Member</td>
                                <td class="px-4 py-3">{{ $member->name }}</td>
                                <td class="px-4 py-3">{{ $member->learning_path ?? '-' }}</td>
                            </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mb-20">
            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <select name="status" class="w-full border rounded p-2">
                <option value="pending" {{ $group->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ $group->status == 'approved' ? 'selected' : '' }}>Terverifikasi (Approved)</option>
                <option value="rejected" {{ $group->status == 'rejected' ? 'selected' : '' }}>Ditolak (Rejected)</option>
            </select>
        </div>

        <button type="submit" class="w-full cursor-pointer bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded">Simpan Perubahan</button>
    </form>

@endsection
