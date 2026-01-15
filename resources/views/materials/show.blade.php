{{--
============================================================================
VIEW: MATERIALS SHOW
============================================================================

Menampilkan detail materi dan viewer untuk PDF/video.

DATA YANG DITERIMA:
- $classroom : Model Classroom
- $material : Model Material

FITUR:
- Embedded viewer untuk PDF
- Video player untuk video
- Link redirect untuk external links
- Download button
============================================================================
--}}

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $material->title }}
                </h2>
                <p class="text-sm text-gray-500">{{ $classroom->name }}</p>
            </div>
            <div class="flex gap-2">
                @if ($material->isUploadedFile() && $material->file_path && Storage::disk('public')->exists($material->file_path))
                    <a href="{{ route('classrooms.materials.download', [$classroom, $material]) }}"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm">
                        Download
                    </a>
                @endif
                <a href="{{ route('classrooms.show', $classroom) }}"
                    class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 text-sm">
                    Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            {{-- Material Viewer --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">

                    @if ($material->type === 'pdf')
                        {{-- PDF Viewer --}}
                        @if ($material->file_path && Storage::disk('public')->exists($material->file_path))
                            <div class="aspect-[4/3] w-full">
                                <iframe src="{{ asset('storage/' . $material->file_path) }}"
                                    class="w-full h-full border-0" title="{{ $material->title }}">
                                </iframe>
                            </div>
                        @else
                            {{-- File Not Found --}}
                            <div class="text-center py-12 bg-gray-50 rounded-lg">
                                <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <h3 class="mt-4 text-lg font-medium text-gray-900">File PDF</h3>
                                <p class="mt-2 text-gray-500">File belum diupload atau tidak ditemukan.</p>
                                @if (Auth::user()->canManageClasses())
                                    <a href="{{ route('classrooms.materials.edit', [$classroom, $material]) }}"
                                        class="mt-4 inline-block px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                                        Upload File
                                    </a>
                                @endif
                            </div>
                        @endif
                    @elseif($material->type === 'video')
                        {{-- Video Player --}}
                        @if ($material->file_path && Storage::disk('public')->exists($material->file_path))
                            <div class="aspect-video w-full">
                                <video controls class="w-full h-full"
                                    src="{{ asset('storage/' . $material->file_path) }}">
                                    Browser Anda tidak mendukung video player.
                                </video>
                            </div>
                        @else
                            {{-- File Not Found --}}
                            <div class="text-center py-12 bg-gray-50 rounded-lg">
                                <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                                <h3 class="mt-4 text-lg font-medium text-gray-900">File Video</h3>
                                <p class="mt-2 text-gray-500">File belum diupload atau tidak ditemukan.</p>
                                @if (Auth::user()->canManageClasses())
                                    <a href="{{ route('classrooms.materials.edit', [$classroom, $material]) }}"
                                        class="mt-4 inline-block px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                                        Upload File
                                    </a>
                                @endif
                            </div>
                        @endif
                    @elseif($material->type === 'link')
                        {{-- External Link --}}
                        <div class="text-center py-12">
                            <div class="text-6xl mb-4">🔗</div>
                            <h3 class="text-xl font-semibold mb-2">Link Eksternal</h3>
                            <p class="text-gray-500 mb-6">
                                Materi ini tersedia di website eksternal.
                            </p>
                            <a href="{{ $material->external_url }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                                Buka Link
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                            </a>
                        </div>
                    @endif

                </div>
            </div>

            {{-- Material Info --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-2">{{ $material->title }}</h3>

                    @if ($material->description)
                        <p class="text-gray-600 mb-4">{{ $material->description }}</p>
                    @endif

                    <div class="flex flex-wrap gap-4 text-sm text-gray-500">
                        <span>Tipe: {{ strtoupper($material->type) }}</span>
                        @if ($material->file_size)
                            <span>Ukuran: {{ $material->formatted_file_size }}</span>
                        @endif
                        <span>Diupload: {{ $material->created_at->format('d M Y') }}</span>
                    </div>
                </div>
            </div>

            {{-- Edit/Delete for Teacher/Admin --}}
            @if (Auth::user()->canManageClasses())
                <div class="mt-6 flex gap-4">
                    <a href="{{ route('classrooms.materials.edit', [$classroom, $material]) }}"
                        class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 text-sm">
                        Edit Materi
                    </a>
                    <form method="POST" action="{{ route('classrooms.materials.destroy', [$classroom, $material]) }}"
                        onsubmit="return confirm('Yakin ingin menghapus materi ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm">
                            Hapus Materi
                        </button>
                    </form>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
