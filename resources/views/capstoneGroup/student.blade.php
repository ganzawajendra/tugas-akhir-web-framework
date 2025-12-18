@extends('dashboard')

@section('title', 'Dashboard Tim')

@section('dashboard_content')
<div>
    <div class="w-full border-b-2 border-gray-300 mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Capstone Group</h1>
    </div>

    @if ($group)
    <div class="space-y-5">
        <div class="bg-green-100 border-l-4 border-green-700 px-4 py-2 flex items-start justify-between rounded-md">
            <div>
                <h2 class="text-lg font-medium text-green-700">Capstone Group Active</h2>
                <p class="text-sm text-gray-600">Terdaftar di Tim <span>example</span></p>
            </div>
            <div class="bg-green-200 px-2 py-1 rounded-md">
                <p class="text-green-700 font-medium text-sm">approve</p>
            </div>
        </div>
        <div class="flex gap-5 ">
            <div class="w-full">
                <h3 class="text-lg font-medium">Detail Group</h3>
                <div class="border border-gray-300 px-4 py-2 rounded space-y-3">
                    <div>
                        <p class="text-xs uppercase text-gray-500">Capstone Group Name</p>
                        <span class="text-md font-medium">example</span>
                    </div>
                    <div>
                        <p class="text-xs uppercase text-gray-500">Leader</p>
                        <span class="text-md font-medium">example</span>
                    </div>
                    <div>
                        <p class="text-xs uppercase text-gray-500">Use Case</p>
                        <span class="text-md font-medium">example</span>
                    </div>
                    <div>
                        <p class="text-xs uppercase text-gray-500">Status</p>
                        <span class="text-md font-medium">example</span>
                    </div>
                    <div class="border-t border-gray-300 text-end py-2">
                        <p class="text-sm text-gray-600">Terdaftar pada <span class="font-medium">12/12/2023</span></p>
                    </div>
                </div>
            </div>
            <div class="w-full">
                <h3 class="text-lg font-medium">Members in Group</h3>
                <div class="border border-gray-300 px-4 py-2 rounded space-y-3">
                    <div>
                        <p class="text-xs uppercase text-gray-500">Leader</p>
                        <span class="text-md font-medium">example | Machine Learning</span>
                    </div>
                    <div>
                        <p class="text-xs uppercase text-gray-500">Member</p>
                        <span class="text-md font-medium">example | Front-end Web</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @else
        <div class="flex flex-col items-center justify-center py-10 bg-gray-50 rounded-xl">
            <svg class="size-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
            </svg>
            <h2 class="text-xl font-semibold text-gray-700">Anda Belum Memiliki Tim</h2>
            <p class="text-gray-500">Silakan hubungi Admin atau cari tim untuk memulai project capstone.</p>

            <a href="#" class="mt-6 px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Cari Tim Sekarang
            </a>
        </div>
    @endif
</div>
@endsection
