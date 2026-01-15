{{--
============================================================================
VIEW: CLASSROOM SUMMARY
============================================================================

Rekap aktivitas per kelas untuk Teacher/Admin.

DATA YANG DITERIMA:
- $classroom : Model Classroom
- $summary : Collection dengan data per student
============================================================================
--}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Rekap Aktivitas - {{ $classroom->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Back Link --}}
            <div class="mb-6">
                <a href="{{ route('classrooms.show', $classroom) }}" class="text-indigo-600 hover:text-indigo-800">
                    ← Kembali ke {{ $classroom->name }}
                </a>
            </div>

            {{-- Summary Table --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Progress Siswa</h3>

                    @if ($summary->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Siswa
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Total Durasi
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Progress
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($summary as $item)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $item['student']->name }}
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    {{ $item['student']->email }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                @php
                                                    $hours = floor($item['total_duration'] / 3600);
                                                    $minutes = floor(($item['total_duration'] % 3600) / 60);
                                                @endphp
                                                @if ($hours > 0)
                                                    {{ $hours }}j {{ $minutes }}m
                                                @else
                                                    {{ $minutes }} menit
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-32 bg-gray-200 rounded-full h-2.5">
                                                        <div class="bg-indigo-600 h-2.5 rounded-full"
                                                            style="width: {{ $item['completion_progress'] }}%"></div>
                                                    </div>
                                                    <span
                                                        class="text-sm text-gray-700">{{ $item['completion_progress'] }}%</span>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">Belum ada siswa di kelas ini.</p>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
