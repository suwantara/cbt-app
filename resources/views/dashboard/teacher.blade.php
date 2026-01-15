{{--
============================================================================
VIEW: DASHBOARD TEACHER
============================================================================

Dashboard untuk guru menampilkan kelas yang diajar.

DATA YANG DITERIMA:
- $classrooms : Collection kelas yang diajar
- $totalStudents : Total siswa di semua kelas
- $totalMaterials : Total materi yang diupload
============================================================================
--}}

@extends('layouts.app')

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Welcome --}}
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-gray-900">Dashboard Guru</h1>
                <p class="text-gray-600">Selamat datang, {{ Auth::user()->name }}!</p>
            </div>

            {{-- Stats Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Kelas Saya</p>
                    <p class="text-2xl font-bold text-indigo-600">{{ $stats['total_classrooms'] }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Total Siswa</p>
                    <p class="text-2xl font-bold text-green-600">{{ $stats['total_students'] }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Total Materi</p>
                    <p class="text-2xl font-bold text-purple-600">{{ $stats['total_materials'] }}</p>
                </div>
            </div>

            {{-- My Classrooms --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">Kelas Saya</h3>
                        <a href="{{ route('classrooms.create') }}"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm">
                            + Buat Kelas
                        </a>
                    </div>

                    @if ($classrooms->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach ($classrooms as $classroom)
                                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                                    <h4 class="font-semibold text-gray-900">{{ $classroom->name }}</h4>
                                    <p class="text-sm text-gray-500 mb-2">Kode: {{ $classroom->code }}</p>
                                    <div class="flex gap-4 text-sm text-gray-500 mb-3">
                                        <span>{{ $classroom->students_count }} siswa</span>
                                        <span>{{ $classroom->materials_count }} materi</span>
                                    </div>
                                    <a href="{{ route('classrooms.show', $classroom) }}"
                                        class="text-sm text-indigo-600 hover:text-indigo-800">
                                        Lihat Detail →
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">Belum ada kelas. Buat kelas pertamamu!</p>
                    @endif
                </div>
            </div>

        </div>
    </div>
@endsection
