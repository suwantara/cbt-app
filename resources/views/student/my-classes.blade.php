{{--
============================================================================
VIEW: STUDENT MY CLASSES
============================================================================

Menampilkan kelas-kelas yang diikuti oleh siswa.

DATA YANG DITERIMA:
- $enrolledClasses : Collection of Classroom yang diikuti
============================================================================
--}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelas Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Quick Action --}}
            <div class="mb-6">
                <a href="{{ route('student.browse') }}"
                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                    + Cari Kelas Baru
                </a>
            </div>

            {{-- Enrolled Classes --}}
            @if ($enrolledClasses->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($enrolledClasses as $classroom)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                    <a href="{{ route('classrooms.show', $classroom) }}" class="hover:text-indigo-600">
                                        {{ $classroom->name }}
                                    </a>
                                </h3>
                                <p class="text-sm text-gray-600 mb-4">
                                    Pengajar: {{ $classroom->teacher->name }}
                                </p>
                                <div class="text-sm text-gray-500 mb-4">
                                    {{ $classroom->materials_count }} materi
                                </div>
                                <div class="flex gap-3">
                                    <a href="{{ route('classrooms.show', $classroom) }}"
                                        class="text-sm text-indigo-600 hover:text-indigo-800">
                                        Lihat Materi
                                    </a>
                                    <form method="POST" action="{{ route('classrooms.unenroll', $classroom) }}"
                                        class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm text-red-600 hover:text-red-800"
                                            onclick="return confirm('Yakin ingin keluar dari kelas ini?')">
                                            Keluar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada kelas</h3>
                        <p class="mt-1 text-sm text-gray-500">Kamu belum mengikuti kelas apapun.</p>
                        <div class="mt-6">
                            <a href="{{ route('student.browse') }}"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700">
                                Cari Kelas
                            </a>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
