{{--
============================================================================
VIEW: DASHBOARD STUDENT
============================================================================

Dashboard untuk siswa menampilkan kelas yang diikuti dan progress.

DATA YANG DITERIMA:
- $enrolledClasses : Collection kelas yang diikuti dengan progress
============================================================================
--}}

@extends('layouts.app')

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Welcome --}}
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-gray-900">Dashboard Siswa</h1>
                <p class="text-gray-600">Selamat datang, {{ Auth::user()->name }}!</p>
            </div>

            {{-- Quick Actions --}}
            <div class="flex gap-4 mb-8">
                <a href="{{ route('student.browse') }}"
                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                    Cari Kelas Baru
                </a>
                <a href="{{ route('activities.my') }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                    Aktivitas Saya
                </a>
            </div>

            {{-- Enrolled Classes --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Kelas yang Diikuti</h3>

                    @if ($enrolledClasses->count() > 0)
                        <div class="space-y-4">
                            @foreach ($enrolledClasses as $classroom)
                                <div class="border rounded-lg p-4">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <h4 class="font-semibold text-gray-900">{{ $classroom->name }}</h4>
                                            <p class="text-sm text-gray-500">Pengajar: {{ $classroom->teacher->name }}</p>
                                        </div>
                                        <a href="{{ route('classrooms.show', $classroom) }}"
                                            class="text-sm text-indigo-600 hover:text-indigo-800">
                                            Lihat Materi →
                                        </a>
                                    </div>

                                    {{-- Progress Bar --}}
                                    <div class="mt-3">
                                        <div class="flex justify-between text-sm mb-1">
                                            <span class="text-gray-600">Progress</span>
                                            <span class="text-gray-900 font-medium">{{ $classroom->progress ?? 0 }}%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-indigo-600 h-2 rounded-full"
                                                style="width: {{ $classroom->progress ?? 0 }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-500 mb-4">Kamu belum mengikuti kelas apapun.</p>
                            <a href="{{ route('student.browse') }}"
                                class="inline-block px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                                Cari Kelas
                            </a>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
@endsection
