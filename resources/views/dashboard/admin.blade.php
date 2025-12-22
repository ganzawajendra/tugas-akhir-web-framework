@extends('dashboard')

@section('title', 'Dashboard Tim')

@section('dashboard_content')

    <div class="w-full border-b-2 border-gray-300 mb-6 pb-2">
        <h1 class="text-3xl font-medium text-gray-900">Dashboard Admin</h1>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <div class="bg-blue-100 p-6 rounded-lg shadow border-l-4 border-blue-500">
            <h3 class="text-xl font-medium text-blue-700">Total Mahasiswa</h3>
            <p class="text-3xl font-semibold text-blue-900">{{ $totalStudent }} Mahasiswa</p>
            <p class="text-md text-gray-500 mt-2">Peran dan detail anggota.</p>
        </div>

        <div class="bg-cyan-100 p-6 rounded-lg shadow border-l-4 border-cyan-500">
            <h3 class="text-xl font-medium text-cyan-700">Total Capstone Group</h3>
            <p class="text-3xl font-semibold text-cyan-900">{{ $totalGroup }} Group</p>
            <p class="text-md text-gray-500 mt-2">Jumlah kelompok capstone yang terdaftar.</p>
        </div>

        <div class="bg-green-100 p-6 rounded-lg shadow border-l-4 border-green-500">
            <h3 class="text-xl font-medium text-green-700">Progres Keseluruhan</h3>
            <p class="text-3xl font-semibold text-green-900">-%</p>
            <p class="text-md text-gray-500 mt-2">Progres berdasarkan Timeline.</p>
        </div>

    </div>

    <div class="mt-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Informasi Terbaru</h2>
        <div class="border p-4 rounded-lg bg-gray-50">
            <p class="text-gray-600">Selamat datang di sistem manajemen capstone project tim Anda!</p>
        </div>
    </div>
@endsection
