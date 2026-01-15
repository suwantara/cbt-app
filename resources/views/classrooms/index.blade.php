{{--
============================================================================
VIEW: CLASSROOMS INDEX
============================================================================

Menampilkan daftar kelas sesuai role user.

DATA YANG DITERIMA:
- $classrooms : Paginated collection of classrooms

TAMPILAN BERDASARKAN ROLE:
- Admin: Semua kelas dengan filter
- Teacher: Kelas yang diajar
- Student: Kelas aktif untuk enrollment
============================================================================
--}}

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manajemen Kelas') }}
            </h2>
            @if (Auth::user()->canManageClasses())
                <a href="{{ route('classrooms.create') }}"
                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm">
                    + Buat Kelas
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Classroom Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($classrooms as $classroom)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            {{-- Status Badge --}}
                            @if (!$classroom->is_active)
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 mb-2">
                                    Nonaktif
                                </span>
                            @endif

                            {{-- Classroom Info --}}
                            <h3 class="text-lg font-semibold text-gray-900">
                                <a href="{{ route('classrooms.show', $classroom) }}" class="hover:text-indigo-600">
                                    {{ $classroom->name }}
                                </a>
                            </h3>
                            <p class="text-sm text-gray-500 mb-4">
                                Kode: <span class="font-mono font-medium">{{ $classroom->code }}</span>
                            </p>

                            {{-- Teacher Info (jika admin/student) --}}
                            @if (!Auth::user()->isTeacher())
                                <p class="text-sm text-gray-600 mb-4">
                                    Pengajar: {{ $classroom->teacher->name ?? '-' }}
                                </p>
                            @endif

                            {{-- Stats --}}
                            <div class="flex gap-4 text-sm text-gray-500 mb-4">
                                <span>{{ $classroom->students_count }} siswa</span>
                                <span>{{ $classroom->materials_count }} materi</span>
                            </div>

                            {{-- Actions --}}
                            <div class="flex gap-2">
                                <a href="{{ route('classrooms.show', $classroom) }}"
                                    class="text-sm text-indigo-600 hover:text-indigo-800">
                                    Lihat Detail
                                </a>
                                @if (Auth::user()->canManageClasses())
                                    <a href="{{ route('classrooms.edit', $classroom) }}"
                                        class="text-sm text-gray-600 hover:text-gray-800">
                                        Edit
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-gray-500">Tidak ada kelas tersedia.</p>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $classrooms->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
