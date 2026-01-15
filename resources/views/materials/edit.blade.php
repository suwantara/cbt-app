{{--
============================================================================
VIEW: MATERIALS EDIT
============================================================================

Form untuk edit materi yang sudah ada.

DATA YANG DITERIMA:
- $classroom : Model Classroom
- $material : Model Material yang akan diedit
============================================================================
--}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Materi - {{ $classroom->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form method="POST" action="{{ route('classrooms.materials.update', [$classroom, $material]) }}"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Judul Materi --}}
                    <div class="mb-6">
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                            Judul Materi <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="title" id="title" value="{{ old('title', $material->title) }}"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            required>
                        @error('title')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-6">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            Deskripsi
                        </label>
                        <textarea name="description" id="description" rows="3"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $material->description) }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tipe Materi (readonly) --}}
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Tipe Materi
                        </label>
                        <div class="px-4 py-3 bg-gray-100 rounded-lg text-gray-700">
                            {{ strtoupper($material->type) }}
                            <input type="hidden" name="type" value="{{ $material->type }}">
                        </div>
                    </div>

                    {{-- Current File Info --}}
                    @if ($material->file_path)
                        <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                            <p class="text-sm text-blue-800">
                                <strong>File saat ini:</strong> {{ $material->formatted_file_size }}
                            </p>
                        </div>
                    @endif

                    @if ($material->external_url)
                        <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                            <p class="text-sm text-blue-800">
                                <strong>URL saat ini:</strong>
                                <a href="{{ $material->external_url }}" target="_blank"
                                    class="underline">{{ Str::limit($material->external_url, 50) }}</a>
                            </p>
                        </div>
                    @endif

                    {{-- File Upload (untuk PDF/Video) --}}
                    @if (in_array($material->type, ['pdf', 'video']))
                        <div class="mb-6">
                            <label for="file" class="block text-sm font-medium text-gray-700 mb-2">
                                Ganti File (opsional)
                            </label>
                            <input type="file" name="file" id="file"
                                class="w-full border border-gray-300 rounded-lg p-2"
                                accept="{{ $material->type === 'pdf' ? '.pdf' : '.mp4,.webm,.mov' }}">
                            <p class="text-sm text-gray-500 mt-1">
                                Biarkan kosong jika tidak ingin mengganti file.
                            </p>
                            @error('file')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif

                    {{-- External URL (untuk Link) --}}
                    @if ($material->type === 'link')
                        <div class="mb-6">
                            <label for="external_url" class="block text-sm font-medium text-gray-700 mb-2">
                                URL Link <span class="text-red-500">*</span>
                            </label>
                            <input type="url" name="external_url" id="external_url"
                                value="{{ old('external_url', $material->external_url) }}"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="https://youtube.com/watch?v=..." required>
                            @error('external_url')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif

                    {{-- Order --}}
                    <div class="mb-6">
                        <label for="order" class="block text-sm font-medium text-gray-700 mb-2">
                            Urutan
                        </label>
                        <input type="number" name="order" id="order"
                            value="{{ old('order', $material->order) }}"
                            class="w-32 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            min="0">
                        @error('order')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Published Status --}}
                    <div class="mb-6">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_published" value="1"
                                {{ old('is_published', $material->is_published) ? 'checked' : '' }}
                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                            <span class="ml-2 text-sm text-gray-700">Publikasikan materi</span>
                        </label>
                        <p class="text-sm text-gray-500 mt-1">
                            Materi yang tidak dipublikasikan tidak akan terlihat oleh siswa.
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
                    <form method="POST" action="{{ route('classrooms.materials.destroy', [$classroom, $material]) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700"
                            onclick="return confirm('Yakin ingin menghapus materi ini?')">
                            Hapus Materi
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
