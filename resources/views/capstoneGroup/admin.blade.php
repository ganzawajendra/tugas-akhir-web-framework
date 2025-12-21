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
                    @foreach ($allGroups as $group)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $group->group_name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $group->leader->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $group->useCase->title }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ \Carbon\Carbon::parse($group->submittedAt)->translatedFormat('d F Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if ($group->status === 'pending')
                                    <span class="text-yellow-600">Pending</span>
                                @elseif ($group->status === 'rejected')
                                    <span class="text-red-600">Belum Verifikasi</span>
                                @elseif ($group->status === 'approved')
                                    <span class="text-green-600">Terverifikasi</span>
                                @else
                                    <span class="text-gray-600">Unknown</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                <a href="{{ route('admin.edit-capstone-group', $group->id) }}" class="text-yellow-600 hover:text-yellow-900 mr-4">Edit</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
