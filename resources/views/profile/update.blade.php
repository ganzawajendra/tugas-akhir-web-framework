@extends('dashboard')

@section('title', 'Dashboard Tim')

@section('dashboard_content')
    <div class="w-full border-b-2 border-gray-300 mb-6 pb-2">
        <h1 class="text-3xl font-medium text-gray-900">Edit Detail Akun Anda</h1>
    </div>

    @if (session('status'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
            <p>{{ session('status') }}</p>
        </div>
    @endif

    <div class="bg-white ">

        <form method="POST" action="{{ route('profile.update') }}">
            {{-- Menggunakan @method('PATCH') karena kita mendefinisikan route sebagai PATCH --}}
            @csrf
            @method('PATCH')

            <div class="mb-5">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                <input id="name" type="text" name="name"
                       value="{{ old('name', Auth::user()->name) }}" required autofocus
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-5">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Alamat Email</label>
                <input id="email" type="email" name="email"
                       value="{{ old('email', Auth::user()->email) }}" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <button type="submit"
                        class="w-auto flex justify-center py-2 px-6 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
