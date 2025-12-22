@extends('template')

@section('title', 'Halaman Login')

@section('content')
    <div class="flex gap-10 min-h-screen">

        <aside class="w-64 bg-white shadow-lg p-4 border rounded-md border-gray-200 max-h-max">
            <div class="">

                <nav class="space-y-2">

                    @if (Auth::user()->role == 'admin')
                    @php
                        // Cek apakah route Admin Dashboard yang aktif
                        $dashboardActive = Request::routeIs('admin.dashboard');
                        $manageUsersActive = Request::routeIs('admin.manage-users');
                        $manageCapstoneGroupsActive = Request::routeIs('admin.manage-capstone-groups');
                        $editCapstoneGroupActive = Request::routeIs('admin.edit-capstone-group');
                        $profileActive = Request::routeIs('profile');
                        $profileEditActive = Request::routeIs('profile.edit');
                    @endphp

                    <h2 class="text-xl font-bold text-gray-800 mb-6 border-b pb-2">Navigasi Admin</h2>

                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center p-2 text-base font-semibold rounded-lg transition duration-150
                              {{ $dashboardActive ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-100' }}">
                              Dashboard
                            </a>

                    <p
                            class="flex items-center p-2 text-base font-semibold rounded-lg transition duration-150 text-gray-400">
                            Manage Timelines
                    </p>

                    <a href="{{ route('admin.manage-capstone-groups') }}"
                        class="flex items-center p-2 text-base font-semibold rounded-lg transition duration-150
                        {{ $manageCapstoneGroupsActive || $editCapstoneGroupActive ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-100' }}">
                        Manage Capstone Groups
                     </a>

                    <a href="{{ route('admin.manage-users') }}"
                        class="flex items-center p-2 text-base font-semibold rounded-lg transition duration-150
                        {{ $manageUsersActive ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-100' }}">
                        Manage Users
                    </a>
                    <a href="{{ route('profile') }}"
                        class="flex items-center p-2 text-base font-semibold rounded-lg transition duration-150
                              {{ $profileActive || $profileEditActive ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-100' }}">
                        Profile
                    </a>

                    @else
                        @php
                            // Cek apakah route Student Dashboard yang aktif
                            $dashboardActive = Request::routeIs('student.dashboard');
                            $profileActive = Request::routeIs('profile');
                            $capstoneGroupActive = Request::routeIs('student.capstone-group');
                            $addCapstoneGroupActive = Request::routeIs('student.capstone-group.add');
                            $profileEditActive = Request::routeIs('profile.edit');
                        @endphp

                    <h2 class="text-xl font-bold text-gray-800 mb-6 border-b pb-2">Navigasi Student</h2>
                    <a href="{{ route('student.dashboard') }}"
                       class="flex items-center p-2 text-base font-semibold rounded-lg transition duration-150
                              {{ $dashboardActive ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-100' }}">
                              Dashboard
                            </a>
                    <a href="{{ route('student.capstone-group') }}"
                       class="flex items-center p-2 text-base font-semibold rounded-lg transition duration-150
                              {{ $capstoneGroupActive || $addCapstoneGroupActive ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-100' }}">
                              Capstone Group
                            </a>

                            <p
                            class="flex items-center p-2 text-base font-semibold rounded-lg transition duration-150 text-gray-400">
                            Timeline
                        </p>

                        <p
                        class="flex items-center p-2 text-base font-semibold rounded-lg transition duration-150 text-gray-400">
                        Document
                     </p>

                    <a href="{{ route('profile') }}"
                        class="flex items-center p-2 text-base font-semibold rounded-lg transition duration-150
                              {{ $profileActive || $profileEditActive ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-100' }}">
                            Profile
                    </a>
                    @endif
                </nav>
            </div>
        </aside>

        <main class="flex-1">
            <div class="bg-white p-5 rounded-md shadow-lg">
                @yield('dashboard_content')
            </div>
        </main>
    </div>
@endsection

@push('scripts')
@endpush
