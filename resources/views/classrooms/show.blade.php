{{--
============================================================================
VIEW: CLASSROOM SHOW (DETAIL)
============================================================================

Menampilkan detail kelas beserta materi dan siswa.

DATA YANG DITERIMA:
- $classroom : Model Classroom with relations (teacher, students, materials)

SECTIONS:
1. Info Kelas (nama, kode, deskripsi, guru)
2. Daftar Materi (dengan link ke materials.show)
3. Daftar Siswa (untuk teacher/admin)
4. Actions (edit, delete, enroll/unenroll)
============================================================================
--}}

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $classroom->name }}
                </h2>
                <p class="text-sm text-gray-500">Kode: {{ $classroom->code }}</p>
            </div>
            @if (Auth::user()->canManageClasses())
                <div class="flex gap-2">
                    <a href="{{ route('classrooms.materials.create', $classroom) }}"
                        class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm">
                        + Tambah Materi
                    </a>
                    <a href="{{ route('classrooms.edit', $classroom) }}"
                        class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 text-sm">
                        Edit Kelas
                    </a>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Flash Messages --}}
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Main Content: Materials --}}
                <div class="lg:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold mb-4">Materi Pembelajaran</h3>

                            @forelse($classroom->materials as $material)
                                <div class="border-b last:border-b-0 py-4">
                                    <div class="flex justify-between items-start">
                                        <div class="flex gap-3">
                                            {{-- Type Icon --}}
                                            <div
                                                class="w-10 h-10 rounded-lg flex items-center justify-center
                                                @if ($material->type === 'pdf') bg-red-100 text-red-600
                                                @elseif($material->type === 'video') bg-blue-100 text-blue-600
                                                @else bg-gray-100 text-gray-600 @endif">
                                                @if ($material->type === 'pdf')
                                                    PDF
                                                @elseif($material->type === 'video')
                                                    VID
                                                @else
                                                    LINK
                                                @endif
                                            </div>
                                            <div>
                                                <a href="{{ route('classrooms.materials.show', [$classroom, $material]) }}"
                                                    class="font-medium text-gray-900 hover:text-indigo-600">
                                                    {{ $material->title }}
                                                </a>
                                                <p class="text-sm text-gray-500">
                                                    {{ $material->type === 'link' ? 'Link Eksternal' : $material->formatted_file_size }}
                                                </p>
                                            </div>
                                        </div>
                                        @if ($material->isUploadedFile())
                                            <a href="{{ route('classrooms.materials.download', [$classroom, $material]) }}"
                                                class="text-sm text-indigo-600 hover:text-indigo-800">
                                                Download
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-500 text-center py-8">
                                    Belum ada materi di kelas ini.
                                </p>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- Sidebar: Class Info & Students --}}
                <div class="space-y-6">
                    {{-- Class Info --}}
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-semibold mb-4">Info Kelas</h3>
                        <dl class="space-y-2 text-sm">
                            <div>
                                <dt class="text-gray-500">Pengajar</dt>
                                <dd class="font-medium">{{ $classroom->teacher->name }}</dd>
                            </div>
                            <div>
                                <dt class="text-gray-500">Status</dt>
                                <dd>
                                    @if ($classroom->is_active)
                                        <span class="text-green-600">Aktif</span>
                                    @else
                                        <span class="text-red-600">Nonaktif</span>
                                    @endif
                                </dd>
                            </div>
                            <div>
                                <dt class="text-gray-500">Jumlah Siswa</dt>
                                <dd class="font-medium">{{ $classroom->students->count() }}</dd>
                            </div>
                        </dl>

                        @if ($classroom->description)
                            <div class="mt-4 pt-4 border-t">
                                <p class="text-sm text-gray-600">{{ $classroom->description }}</p>
                            </div>
                        @endif

                        {{-- Enroll/Unenroll Button for Students --}}
                        @if (Auth::user()->isStudent())
                            @if ($classroom->hasStudent(Auth::user()))
                                <form method="POST" action="{{ route('classrooms.unenroll', $classroom) }}"
                                    class="mt-4">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm"
                                        onclick="return confirm('Yakin ingin keluar dari kelas ini?')">
                                        Keluar dari Kelas
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('classrooms.enroll', $classroom) }}"
                                    class="mt-4">
                                    @csrf
                                    <button type="submit"
                                        class="w-full px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm">
                                        Gabung Kelas
                                    </button>
                                </form>
                            @endif
                        @endif
                    </div>

                    {{-- Student List (for Teacher/Admin) --}}
                    @if (Auth::user()->canManageClasses())
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                            <h3 class="text-lg font-semibold mb-4">Daftar Siswa</h3>
                            @forelse($classroom->students as $student)
                                <div class="py-2 border-b last:border-b-0">
                                    <p class="font-medium text-sm">{{ $student->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $student->email }}</p>
                                </div>
                            @empty
                                <p class="text-gray-500 text-sm">Belum ada siswa terdaftar.</p>
                            @endforelse

                            @if ($classroom->students->count() > 0)
                                <a href="{{ route('activities.classroom-summary', $classroom) }}"
                                    class="block mt-4 text-sm text-indigo-600 hover:text-indigo-800">
                                    Lihat Rekap Aktivitas →
                                </a>
                            @endif
                        </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
