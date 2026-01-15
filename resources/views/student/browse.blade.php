{{--
============================================================================
VIEW: STUDENT BROWSE CLASSES
============================================================================

Menampilkan daftar kelas tersedia untuk enrollment.

DATA YANG DITERIMA:
- $availableClasses : Paginated collection of active classrooms not enrolled

FITUR:
- Grid kelas tersedia
- Tombol enroll
- Enroll by code
============================================================================
--}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Cari Kelas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Enroll by Code --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Gabung dengan Kode Kelas</h3>
                <form method="POST" action="{{ route('student.enroll-by-code') }}" class="flex gap-4">
                    @csrf
                    <input type="text" name="code" placeholder="Masukkan kode kelas (contoh: KELAS-XXXXX)"
                        class="flex-1 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 font-mono"
                        required>
                    <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                        Gabung
                    </button>
                </form>
                @error('code')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Flash Messages --}}
            @if (session('error'))
                <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Available Classes --}}
            <h3 class="text-lg font-semibold mb-4">Kelas Tersedia</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($availableClasses as $classroom)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                {{ $classroom->name }}
                            </h4>
                            <p class="text-sm text-gray-600 mb-4">
                                Pengajar: {{ $classroom->teacher->name }}
                            </p>
                            <div class="flex gap-4 text-sm text-gray-500 mb-4">
                                <span>{{ $classroom->students_count }} siswa</span>
                                <span>{{ $classroom->materials_count }} materi</span>
                            </div>

                            <form method="POST" action="{{ route('classrooms.enroll', $classroom) }}">
                                @csrf
                                <button type="submit"
                                    class="w-full px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm">
                                    Gabung Kelas
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-gray-500">Tidak ada kelas tersedia untuk saat ini.</p>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $availableClasses->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
