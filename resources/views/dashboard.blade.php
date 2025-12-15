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
                        $profileActive = Request::routeIs('profile');
                    @endphp

                    <h2 class="text-xl font-bold text-gray-800 mb-6 border-b pb-2">Navigasi Admin</h2>

                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center p-2 text-base font-semibold rounded-lg transition duration-150
                              {{ $dashboardActive ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-100' }}">
                              <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10v11h18V10M3 10l9-6 9 6M3 10h18"></path></svg>
                              Dashboard
                            </a>

                    <a href="#"
                            class="flex items-center p-2 text-base font-semibold rounded-lg transition duration-150">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Manage Timelines
                    </a>

                    <a href="#"
                        class="flex items-center p-2 text-base font-semibold rounded-lg transition duration-150">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2-4v4m0 0v-4m0 4h-4m4 0v4m0-4h-4"></path></svg>
                            Manage Documents
                     </a>

                    <a href="{{ route('admin.manage-users') }}"
                        class="flex items-center p-2 text-base font-semibold rounded-lg transition duration-150
                        {{ $manageUsersActive ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-100' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14c-4.418 0-8 2.067-8 4.602V21h16v-2.398c0-2.535-3.582-4.602-8-4.602z"></path></svg>
                            Manage Users
                    </a>
                    <a href="{{ route('profile') }}"
                        class="flex items-center p-2 text-base font-semibold rounded-lg transition duration-150
                              {{ $profileActive ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-100' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14c-4.418 0-8 2.067-8 4.602V21h16v-2.398c0-2.535-3.582-4.602-8-4.602z"></path></svg>
                            Profile
                    </a>

                    @else
                        @php
                            // Cek apakah route Student Dashboard yang aktif
                            $dashboardActive = Request::routeIs('student.dashboard');
                            $profileActive = Request::routeIs('profile');
                        @endphp

                    <h2 class="text-xl font-bold text-gray-800 mb-6 border-b pb-2">Navigasi Student</h2>
                    <a href="{{ route('student.dashboard') }}"
                       class="flex items-center p-2 text-base font-semibold rounded-lg transition duration-150
                              {{ $dashboardActive ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-100' }}">
                              <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10v11h18V10M3 10l9-6 9 6M3 10h18"></path></svg>
                              Dashboard
                            </a>

                            <a href="#"
                            class="flex items-center p-2 text-base font-semibold rounded-lg transition duration-150">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Timeline
                        </a>

                        <a href="#"
                        class="flex items-center p-2 text-base font-semibold rounded-lg transition duration-150">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2-4v4m0 0v-4m0 4h-4m4 0v4m0-4h-4"></path></svg>
                        Document
                     </a>

                    <a href="{{ route('profile') }}"
                        class="flex items-center p-2 text-base font-semibold rounded-lg transition duration-150
                              {{ $profileActive ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-100' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14c-4.418 0-8 2.067-8 4.602V21h16v-2.398c0-2.535-3.582-4.602-8-4.602z"></path></svg>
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
