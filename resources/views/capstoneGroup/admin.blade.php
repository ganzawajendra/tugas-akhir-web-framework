@extends('dashboard')

@section('title', 'Dashboard Tim')

@section('dashboard_content')
    <div>
        <div class="w-full border-b-2 border-gray-300 mb-6 pb-2">
            <h1 class="text-3xl font-medium text-gray-900">Manage Capstone Group</h1>
        </div>
        <div>
            <table class="min-w-full divide-y divide-gray-200">
    <thead class="bg-gray-200">
        <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No.</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Leader's Email</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Use Case</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Submitted At</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
        </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-200">
        {{-- Gunakan forelse untuk menangani data kosong --}}
        @forelse ($allGroups as $group)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $loop->iteration }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $group->group_name }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $group->leader->email }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $group->useCase->title }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                    {{ \Carbon\Carbon::parse($group->submittedAt)->translatedFormat('d F Y') }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                    @if ($group->status === 'pending')
                        <span class="text-yellow-600 font-medium">Pending</span>
                    @elseif ($group->status === 'rejected')
                        <span class="text-red-600 font-medium">Ditolak</span>
                    @elseif ($group->status === 'approved')
                        <span class="text-green-600 font-medium">Terverifikasi</span>
                    @else
                        <span class="text-gray-600">Unknown</span>
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <a href="{{ route('admin.edit-capstone-group', $group->id) }}" class="text-yellow-600 hover:text-yellow-900">Edit</a>
                </td>
            </tr>
        @empty
            {{-- Bagian ini akan tampil jika $allGroups kosong --}}
            <tr>
                <td colspan="7" class="px-6 py-10 whitespace-nowrap text-center text-sm text-gray-500 italic">
                    <div class="flex flex-col items-center justify-center">
                        <svg class="w-10 h-10 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                        </svg>
                        <span>Belum ada data Capstone Group terdaftar.</span>
                    </div>
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
        </div>
    </div>
@endsection
