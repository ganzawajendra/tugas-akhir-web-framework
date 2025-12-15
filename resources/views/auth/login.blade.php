@extends('template')

@section('title', 'Halaman Login')

@section('content')
    <div class="flex items-center justify-center min-h-screen bg-gray-100 p-4 sm:p-6 lg:p-8">

        <div class="w-full">

            <div class="">

                <div class="mb-8">
                    <h1 class="text-4xl font-medium text-gray-900">
                        Selamat Datang Kembali
                    </h1>
                    <p class="text-gray-500 text-xl">
                        Silakan login untuk melanjutkan ke dashboard Anda.
                    </p>
                </div>

                @if (session('failed'))
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                        {{ session('failed') }}
                    </div>
                @endif
                <form method="POST" action="{{ route('login.post') }}" class="w-1/2">
                    @csrf
                    <div class="mb-5">
                        <label for="email" class="block text-md text-gray-900 mb-2">Alamat Email</label>
                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               autocomplete="email"
                               placeholder="fufufafa@dinasti.com"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-gray-900 placeholder-gray-400 transition duration-150 ease-in-out">

                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="password" class="block text-md text-gray-900 mb-2">Password</label>
                        <input id="password"
                               type="password"
                               name="password"
                               required
                               autocomplete="current-password"
                               placeholder="••••••••"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-gray-900 placeholder-gray-400 transition duration-150 ease-in-out">

                        @error('password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center">
                            <input id="remember_me" name="remember" type="checkbox" class="h-4 w-4 text-gray-600 border-gray-300 rounded focus:ring-gray-500">
                            <label for="remember_me" class="ml-2 block text-md text-gray-900">
                                Ingat Saya
                            </label>
                        </div>
                    </div>

                    <div>
                        <button type="submit"
                                class="w-full cursor-pointer flex justify-center py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-gray-600 hover:bg-gray-700  transition duration-150 ease-in-out">
                            Login
                        </button>
                    </div>
                    <div class="mt-6 text-center">
                        <p class="text-sm text-gray-600">
                            Belum punya akun?
                            <a href="/register" class="text-blue-600 hover:text-blue-700 font-medium">Daftar sekarang</a>
                        </p>
                    </div>
                </form>

            </div>


        </div>
        </div>
@endsection

@push('scripts')

@endpush
