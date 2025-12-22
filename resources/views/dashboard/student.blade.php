@extends('dashboard')

@section('title', 'Dashboard Tim')

@section('dashboard_content')
<div>
    <div class="w-full border-b-2 border-gray-300 mb-6 pb-2">
        <h1 class="text-3xl font-medium text-gray-900">Dashboard Student</h1>
    </div>
    <div class="mb-6">
        <h2 class="text-2xl">Capstone Project</h2>
        <p class="text-gray-500">Capstone Project adalah proyek akhir yang dirancang untuk mengaplikasikan pengetahuan dan keterampilan yang telah Anda pelajari selama program bootcamp. Proyek ini bertujuan untuk memberikan pengalaman praktis dalam menyelesaikan masalah dunia nyata melalui kolaborasi tim dan inovasi teknologi.</p>
    </div>

    @if ($group)
        @if ($group->status === 'pending')
            <div class="bg-yellow-100 border-l-4 border-yellow-700 px-4 py-2 flex items-start justify-between rounded-md">
                <div>
                    <h2 class="text-lg font-medium text-yellow-700">Capstone Group Pending</h2>
                    <p class="text-sm text-gray-600">Terdaftar di <span>{{ $group->group_name }}</span></p>
                </div>
                <div class="bg-yellow-200 px-2 py-1 rounded-md">
                    <p class="text-yellow-700 font-medium text-sm">{{ $group->status }}</p>
                </div>
            </div>
        @elseif ($group->status === 'approved')
            <div class="bg-green-100 border-l-4 border-green-700 px-4 py-2 flex items-start justify-between rounded-md">
                <div>
                    <h2 class="text-lg font-medium text-green-700">Capstone Group Active</h2>
                    <p class="text-sm text-gray-600">Terdaftar di <span>{{ $group->group_name }}</span></p>
                </div>
                <div class="bg-green-200 px-2 py-1 rounded-md">
                    <p class="text-green-700 font-medium text-sm">{{ $group->status }}</p>
                </div>
            </div>
        @elseif ($group->status === 'rejected')
            <div class="bg-red-100 border-l-4 border-red-700 px-4 py-2 flex items-start justify-between rounded-md">
                <div>
                    <h2 class="text-lg font-medium text-red-700">Capstone Group Rejected</h2>
                    <p class="text-sm text-gray-600">Gagal terdaftar di <span>{{ $group->group_name }}</span></p>
                </div>
                <div class="bg-red-200 px-2 py-1 rounded-md">
                    <p class="text-red-700 font-medium text-sm">{{ $group->status }}</p>
                </div>
            </div>
        @endif
    @else
        <div class="bg-gray-100 border-l-4 border-gray-700 px-4 py-2 flex items-start justify-between rounded-md">
            <div>
                <h2 class="text-lg font-medium text-gray-700">Anda belum memiliki Group</h2>
                <p class="text-sm text-gray-600">Silahkan untuk membuat group dengan teman Anda</p>
            </div>
        </div>
    @endif
</div>
@endsection
