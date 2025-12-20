@extends('dashboard')

@section('title', 'Dashboard Tim')

@section('dashboard_content')
<div>
    <div class="w-full border-b-2 border-gray-300 mb-6 pb-2">
        <h1 class="text-3xl font-medium text-gray-900">Add Group</h1>
        <p class="text-gray-500">Silahkan lengkapi data Capstone Group di bawah ini</p>
    </div>
    <div>
        <form method="POST" action="{{ route('student.capstone-group.store') }}" class="w-1/2">
                    @csrf
                    <div class="mb-5">
                        <label for="group-name" class="block text-md font-medium text-gray-900">Nama Tim</label>
                        <p class="text-sm text-gray-500 mb-2">Anda otomatis menjadi leader pada tim ini</p>
                        <input id="group-name"
                               type="text"
                               name="group-name"
                               value="{{ old('group-name') }}"
                               required
                               autofocus
                               autocomplete="group-name"
                               placeholder="Tim Sukses"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-gray-900 placeholder-gray-400 transition duration-150 ease-in-out">

                        @error('group-name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-5">
                        <label for="useCaseId" class="block text-md font-medium text-gray-900">Pilih Use Case</label>
                        <p class="text-sm text-gray-500 mb-2">Usecase - difficulty</p>
                        <select id="useCaseId"
                                name="useCaseId"
                                required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-gray-900 bg-white transition duration-150 ease-in-out">
                            <option value="" disabled selected>Pilih Use Case Proyek</option>

                            @foreach($useCases as $uc)
                                <option value="{{ $uc->id }}" {{ old('useCaseId') == $uc->id ? 'selected' : '' }}>
                                    {{ $uc->title }} - {{ $uc->difficulty }}
                                </option>
                            @endforeach
                        </select>

                        @error('useCaseId')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-5">
                        <label for="member1" class="block text-md font-medium text-gray-900 mb-2">Tambah Anggota 1 (Email)</label>
                        <input list="userEmailList" id="member1" name="member1" value="{{ old('member1') }}"
                            placeholder="example1@mail.com"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-gray-900 shadow-sm transition">
                        @error('member1')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="member2" class="block text-md font-medium text-gray-900 mb-2">Tambah Anggota 2 (Email)</label>
                        <input list="userEmailList" id="member2" name="member2" value="{{ old('member2') }}"
                            placeholder="example2@mail.com"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-gray-900 shadow-sm transition">
                        @error('member2')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>


                    <datalist id="userEmailList">
                        @foreach($availableUsers as $user)
                            <option value="{{ $user->email }}">{{ $user->name }}</option>
                        @endforeach
                    </datalist>
                        <button type="submit"
                                class="w-full cursor-pointer flex justify-center py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-gray-600 hover:bg-gray-700  transition duration-150 ease-in-out">
                            Buat Group
                        </button>
                    </div>
                </form>
    </div>
</div>
@endsection
