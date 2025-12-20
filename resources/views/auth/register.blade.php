@extends('template')

@section('title', 'Halaman Login')

@section('content')
    <div class="flex items-center justify-center min-h-screen bg-gray-100 p-4 sm:p-6 lg:p-8">

        <div class="w-full">

            <div class="">

                <div class="mb-8">
                    <h1 class="text-4xl font-medium text-gray-900">
                        Daftarkan Akun Anda
                    </h1>
                    <p class="text-gray-500 text-xl">
                        Silakan masukkan data di bawah ini dengan benar.
                    </p>
                </div>

                @if (session('failed'))
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                        {{ session('failed') }}
                    </div>
                @endif
                <form method="POST" action="{{ route('register.post') }}" class="w-1/2">
                    @csrf
                    <div class="mb-5">
                        <label for="name" class="block text-md text-gray-900 mb-2">Nama Lengkap</label>
                        <input id="name"
                               type="text"
                               name="name"
                               value="{{ old('name') }}"
                               required
                               autofocus
                               autocomplete="name"
                               placeholder="Fulan Bin Fulanah"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-gray-900 placeholder-gray-400 transition duration-150 ease-in-out">

                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-5">
                        <label for="email" class="block text-md text-gray-900 mb-2">Alamat Email</label>
                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               autocomplete="email"
                               placeholder="fulan@mail.com"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-gray-900 placeholder-gray-400 transition duration-150 ease-in-out">

                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="learning_path" class="block font-medium text-sm text-gray-700">Learning Path</label>
                        <select id="learning_path" name="learning_path" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-gray-900 placeholder-gray-400 transition duration-150 ease-in-out">
                            <option value="" disabled selected>Pilih Learning Path Anda</option>
                            <option value="Front-End Web & Back-End" {{ old('learning_path') == 'Front-End Web & Back-End' ? 'selected' : '' }}>
                                Front-End Web & Back-End
                            </option>
                            <option value="React & Back-End" {{ old('learning_path') == 'React & Back-End' ? 'selected' : '' }}>
                                React & Back-End
                            </option>
                            <option value="Machine Learning" {{ old('learning_path') == 'Machine Learning' ? 'selected' : '' }}>
                                Machine Learning
                            </option>
                        </select>
                        @error('learning_path')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="password" class="block text-md text-gray-900 mb-2">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="••••••••"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-6">
                        <label for="password_confirmation" class="block text-md text-gray-900 mb-2">Konfirmasi Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <button type="submit"
                                class="w-full cursor-pointer flex justify-center py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-gray-600 hover:bg-gray-700  transition duration-150 ease-in-out">
                            Register
                        </button>
                    </div>
                    <div class="mt-6 text-center">
                        <p class="text-sm text-gray-600">
                            Sudah punya akun?
                            <a href="/login" class="text-blue-600 hover:text-blue-700 font-medium">Login sekarang</a>
                        </p>
                    </div>
                </form>

            </div>


        </div>
        </div>
@endsection

@push('scripts')

@endpush
