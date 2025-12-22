@extends('dashboard')

@section('title', 'Dashboard Tim')

@section('dashboard_content')
<div>
    <div class="w-full border-b-2 border-gray-300 mb-6 pb-2">
        <h1 class="text-3xl font-medium text-gray-900">Capstone Group</h1>
    </div>

    @if ($group)
        @if ($group->status === 'pending')
            <div class="bg-yellow-100 border-l-4 border-yellow-700 px-4 py-2 flex items-start justify-between rounded-md mb-5">
                <div>
                    <h2 class="text-lg font-medium text-yellow-700">Capstone Group Pending</h2>
                    <p class="text-sm text-gray-600">Terdaftar di <span>{{ $group->group_name }}</span></p>
                </div>
                <div class="bg-yellow-200 px-2 py-1 rounded-md">
                    <p class="text-yellow-700 font-medium text-sm">{{ $group->status }}</p>
                </div>
            </div>
        @elseif ($group->status === 'approved')
            <div class="bg-green-100 border-l-4 border-green-700 px-4 py-2 flex items-start justify-between rounded-md mb-5">
                <div>
                    <h2 class="text-lg font-medium text-green-700">Capstone Group Active</h2>
                    <p class="text-sm text-gray-600">Terdaftar di <span>{{ $group->group_name }}</span></p>
                </div>
                <div class="bg-green-200 px-2 py-1 rounded-md">
                    <p class="text-green-700 font-medium text-sm">{{ $group->status }}</p>
                </div>
            </div>
        @elseif ($group->status === 'rejected')
            <div class="bg-red-100 border-l-4 border-red-700 px-4 py-2 flex items-start justify-between rounded-md mb-5">
                <div>
                    <h2 class="text-lg font-medium text-red-700">Capstone Group Rejected</h2>
                    <p class="text-sm text-gray-600">Gagal terdaftar di <span>{{ $group->group_name }}</span></p>
                </div>
                <div class="bg-red-200 px-2 py-1 rounded-md">
                    <p class="text-red-700 font-medium text-sm">{{ $group->status }}</p>
                </div>
            </div>
        @endif

        <div class="flex gap-5 ">
            <div class="w-full">
                <h3 class="text-lg font-medium">Detail Group</h3>
                <div class="border border-gray-300 px-4 py-2 rounded space-y-3">
                    <div>
                        <p class="text-xs uppercase text-gray-500">Capstone Group Name</p>
                        <span class="text-md font-medium">{{ $group->group_name }}</span>
                    </div>
                    <div>
                        <p class="text-xs uppercase text-gray-500">Leader</p>
                        <span class="text-md font-medium">{{ $group->leader->name }} | {{$group->leader->email}}</span>
                    </div>
                    <div>
                        <p class="text-xs uppercase text-gray-500">Use Case</p>
                        <span class="text-md font-medium">{{ $group->useCase->title }}</span>
                    </div>
                    <div>
                        <p class="text-xs uppercase text-gray-500">Status</p>
                        <span class="text-md font-medium
                            @if($group->status == 'pending') text-yellow-600
                            @elseif($group->status == 'approved') text-green-600
                            @elseif($group->status == 'rejected') text-red-600
                            @else text-gray-600 @endif">
                            {{ ucfirst($group->status) }}
                        </span>
                    </div>
                    <div class="border-t border-gray-300 text-end py-2">
                        <p class="text-sm text-gray-600">
                            Terdaftar pada <span class="font-medium">{{ \Carbon\Carbon::parse($group->submittedAt)->translatedFormat('d F Y') }}</span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="w-full">
                <h3 class="text-lg font-medium">Members in Group</h3>
                <div class="border border-gray-300 px-4 py-2 rounded space-y-3">
                    <div>
                        <p class="text-xs uppercase text-gray-500">Leader</p>
                        <span class="text-md font-medium">{{ $group->leader->name }} | {{$group->leader->learning_path}}</span>
                    </div>
                    @if($group->members)
                        @foreach($group->members as $member)
                            @if($member->id !== $group->leaderId)
                                {{-- Isi data member --}}
                                <div>
                                    <p class="text-xs uppercase text-gray-500">Member</p>
                                    <span class="text-md font-medium">{{ $member->name }} | {{$member->learning_path}}</span>
                                </div>
                            @endif
                        @endforeach
                    @endif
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

            <a href="{{ route('student.capstone-group.add') }}" class="mt-6 px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Cari Tim Sekarang
            </a>
        </div>
    @endif
</div>
@endsection
