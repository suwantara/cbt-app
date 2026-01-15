{{--
============================================================================
VIEW: MATERIALS INDEX
============================================================================

List materi dalam kelas.

DATA YANG DITERIMA:
- $classroom : Model Classroom
- $materials : Collection of Material
============================================================================
--}}

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Materi - {{ $classroom->name }}
                </h2>
            </div>
            @if (Auth::user()->canManageClasses())
                <a href="{{ route('classrooms.materials.create', $classroom) }}"
                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm">
                    + Tambah Materi
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Back to Classroom --}}
            <div class="mb-6">
                <a href="{{ route('classrooms.show', $classroom) }}" class="text-indigo-600 hover:text-indigo-800">
                    ← Kembali ke {{ $classroom->name }}
                </a>
            </div>

            {{-- Materials List --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @forelse($materials as $material)
                        <div class="border-b last:border-b-0 py-4 flex justify-between items-center">
                            <div class="flex gap-4 items-center">
                                {{-- Order Number --}}
                                <div
                                    class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-sm font-medium text-gray-600">
                                    {{ $material->order }}
                                </div>

                                {{-- Material Info --}}
                                <div>
                                    <a href="{{ route('classrooms.materials.show', [$classroom, $material]) }}"
                                        class="font-medium text-gray-900 hover:text-indigo-600">
                                        {{ $material->title }}
                                    </a>
                                    <div class="flex gap-3 text-sm text-gray-500">
                                        <span>{{ strtoupper($material->type) }}</span>
                                        @if ($material->file_size)
                                            <span>{{ $material->formatted_file_size }}</span>
                                        @endif
                                        @if (!$material->is_published)
                                            <span class="text-yellow-600">Draft</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="flex gap-3">
                                @if ($material->isUploadedFile())
                                    <a href="{{ route('classrooms.materials.download', [$classroom, $material]) }}"
                                        class="text-sm text-gray-600 hover:text-gray-800">
                                        Download
                                    </a>
                                @endif
                                @if (Auth::user()->canManageClasses())
                                    <a href="{{ route('classrooms.materials.edit', [$classroom, $material]) }}"
                                        class="text-sm text-indigo-600 hover:text-indigo-800">
                                        Edit
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <p class="text-gray-500">Belum ada materi.</p>
                            @if (Auth::user()->canManageClasses())
                                <a href="{{ route('classrooms.materials.create', $classroom) }}"
                                    class="inline-block mt-4 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm">
                                    + Tambah Materi Pertama
                                </a>
                            @endif
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
