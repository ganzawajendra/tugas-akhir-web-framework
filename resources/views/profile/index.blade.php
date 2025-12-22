@extends('dashboard')

@section('title', 'Dashboard Tim')

@section('dashboard_content')
    <div class="w-full border-b-2 border-gray-300 mb-6 pb-2">
        <h1 class="text-3xl font-medium text-gray-900">Detail Akun Anda</h1>
    </div>

    <div class="space-y-6">
        <div class="bg-gray-100 border border-gray-200 p-6 rounded-lg shadow-md w-1/2">
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">Informasi Dasar</h2>

            <div class="py-2 flex justify-between">
                <span class="text-gray-600 font-medium">Nama:</span>
                <span class="text-gray-800 font-semibold">{{ Auth::user()->name }}</span>
            </div>

            <div class="py-2 flex justify-between">
                <span class="text-gray-600 font-medium">Email:</span>
                <span class="text-gray-800">{{ Auth::user()->email }}</span>
            </div>

            <div class="py-2 flex justify-between">
                <span class="text-gray-600 font-medium">Verifikasi Email:</span>
                @if (Auth::user()->email_verified_at)
                    <span class="text-green-600 font-semibold">Terverifikasi</span>
                @else
                    <span class="text-red-600 font-semibold">Belum Terverifikasi</span>
                @endif
            </div>
        </div>
            <a href="{{ route('profile.edit') }}"
             class="bg-yellow-600 text-white px-4 py-2 rounded-lg shadow hover:bg-yellow-700 cursor-pointer transition duration-150">
                Edit Profil
            </a>
    </div>
@endsection
