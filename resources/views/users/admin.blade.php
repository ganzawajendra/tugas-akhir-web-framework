@extends('dashboard')

@section('title', 'Manajemen Pengguna')

@section('dashboard_content')
    <div class="w-full border-b-2 border-gray-300 mb-6 pb-2">
        <h1 class="text-3xl font-medium text-gray-900">Manage Users (Student & Admin)</h1>
    </div>

{{-- Tambahkan pesan sukses/error dari Controller, misalnya setelah Hapus --}}
@if (session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
        <p>{{ session('success') }}</p>
    </div>
@endif
@if (session('error'))
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
        <p>{{ session('error') }}</p>
    </div>
@endif

<div class="bg-white overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-200">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No.</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Capstone Group</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status Verifikasi</th>
                {{-- Ubah perataan header aksi menjadi kanan --}}
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach ($users as $user)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $user->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $user->email }}</td>

                    {{-- Badge Role Dinamis --}}
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                    @php
                        $roleClass = ($user->role === 'admin')
                                     ? 'bg-green-100 text-green-800'
                                     : 'bg-blue-100 text-blue-800';
                    @endphp
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $roleClass }}">
                        {{ $user->role }}
                    </span>
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        @if ($user->capstone_group_id && $user->capstoneGroup)
                            <p class="text-gray-500">
                                {{ $user->capstoneGroup->group_name }}
                            </p>
                        @else
                            <span class="text-gray-400 italic">-</span>
                        @endif
                    </td>

                    {{-- Status Verifikasi --}}
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        @if ($user->email_verified_at)
                            <span class="text-green-600">Terverifikasi</span>
                        @else
                            <span class="text-red-600">Belum Verifikasi</span>
                        @endif
                    </td>

                    {{-- Aksi (Dibuat rata kanan) --}}
                    <td class="px-6 py-4 whitespace-nowrap text-left text-sm font-medium flex justify-start items-center space-x-3">
                        <form action="{{ route('admin.delete-user', $user->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="text-red-600 hover:text-red-900"
                                    {{-- Cek jika user adalah Admin yang sedang login, nonaktifkan hapus --}}
                                    @if (Auth::id() == $user->id)
                                        disabled title="Tidak dapat menghapus diri sendiri" class="text-gray-400 cursor-not-allowed"
                                    @else
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna {{ $user->name }}? Aksi ini tidak bisa dibatalkan.');"
                                    @endif
                                    >
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if ($users->isEmpty())
        <div class="text-center py-10 text-gray-500">
            Belum ada pengguna yang terdaftar.
        </div>
    @endif
</div>
@endsection
