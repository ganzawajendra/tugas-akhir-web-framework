@extends('template')

@section('title', 'Halaman Login')

@section('content')
    <div class="w-full h-screen flex items-start justify-center flex-col px-10 gap-2">
        <h1 class="text-7xl text-gray-900 font-medium">Capstone Project</h1>
        <h3 class="text-2xl text-gray-500">Sistem manajemen capstone project tim Anda untuk memudahkan dalam mengelola proyek Anda.</h3>
        <div class="pt-10 border-t">
            <p class="text-lg text-gray-700">Capstone Project adalah proyek akhir yang dirancang untuk mengaplikasikan pengetahuan dan keterampilan yang telah Anda pelajari selama program bootcamp. Proyek ini bertujuan untuk memberikan pengalaman praktis dalam menyelesaikan masalah dunia nyata melalui kolaborasi tim dan inovasi teknologi.</p>
        </div>
        <a href="/login" class="text-white hover:bg-gray-700 py-2 px-4 rounded font-medium bg-gray-900 transition-all duration-300">Login sekarang</a>
    </div>
@endsection

@push('scripts')
@endpush
