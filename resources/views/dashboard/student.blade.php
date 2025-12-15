@extends('dashboard')

@section('title', 'Dashboard Tim')

@section('dashboard_content')
<div>
    <div class="w-full border-b-2 border-gray-300 mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Dashboard Student</h1>
    </div>
    <div class="mb-6">
        <h2 class="text-2xl">Capstone Project</h2>
        <p class="text-gray-500">Capstone Project adalah proyek akhir yang dirancang untuk mengaplikasikan pengetahuan dan keterampilan yang telah Anda pelajari selama program bootcamp. Proyek ini bertujuan untuk memberikan pengalaman praktis dalam menyelesaikan masalah dunia nyata melalui kolaborasi tim dan inovasi teknologi.</p>
    </div>
    <div class="bg-green-100 border-l-4 border-green-500 rounded-md py-2 px-5">
        <h3 class="text-lg">Anda terdaftar di <span class="font-medium text-green-700">Tim Glory</span></h3>
        <p class="text-gray-600">Anda berperan sebagai <span class="font-medium">Back-End Developer</span> dalam tim ini, dan bertanggung jawab untuk mengembangkan aplikasi capstone project.</p>
        <div class="ml-5 mt-2">
            <span class="font-medium text-sm">List Anggota Tim</span>
            <ul class="list-disc list-inside text-sm text-gray-700">
                <li>Budi Utomo - Front-End Developer</li>
                <li>Sri Wahyuni - Fullstack Developer</li>
                <li>Rahmat Ramadhan - Machine Learning</li>
            </ul>
        </div>
    </div>
</div>
@endsection
