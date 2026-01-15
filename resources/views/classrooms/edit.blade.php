{{--
============================================================================
VIEW: CLASSROOM EDIT
============================================================================

Form untuk mengedit kelas.

DATA YANG DITERIMA:
- $classroom : Model Classroom yang akan diedit

FIELDS:
- name (required) : Nama kelas
- code (required) : Kode unik untuk enrollment
- description (optional) : Deskripsi kelas
- is_active : Status aktif/nonaktif
============================================================================
--}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Kelas') }}: {{ $classroom->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form method="POST" action="{{ route('classrooms.update', $classroom) }}">
                    @csrf
                    @method('PUT')

                    {{-- Nama Kelas --}}
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Kelas <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name', $classroom->name) }}"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            required>
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kode Kelas --}}
                    <div class="mb-6">
                        <label for="code" class="block text-sm font-medium text-gray-700 mb-2">
                            Kode Kelas <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="code" id="code" value="{{ old('code', $classroom->code) }}"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 font-mono"
                            required>
                        @error('code')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-6">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            Deskripsi
                        </label>
                        <textarea name="description" id="description" rows="4"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $classroom->description) }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div class="mb-6">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1"
                                {{ old('is_active', $classroom->is_active) ? 'checked' : '' }}
                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                            <span class="ml-2 text-sm text-gray-700">Kelas Aktif</span>
                        </label>
                        <p class="text-sm text-gray-500 mt-1">
                            Kelas nonaktif tidak akan muncul untuk siswa.
                        </p>
                    </div>

                    {{-- Submit Buttons --}}
                    <div class="flex gap-4">
                        <button type="submit"
                            class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('classrooms.show', $classroom) }}"
                            class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                            Batal
                        </a>
                    </div>
                </form>

                {{-- Delete Section --}}
                <div class="mt-8 pt-8 border-t">
                    <h4 class="text-lg font-semibold text-red-600 mb-4">Zona Berbahaya</h4>
                    <form method="POST" action="{{ route('classrooms.destroy', $classroom) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700"
                            onclick="return confirm('PERINGATAN: Menghapus kelas akan menghapus semua materi dan data aktivitas belajar. Lanjutkan?')">
                            Hapus Kelas
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
