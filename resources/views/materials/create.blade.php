{{--
============================================================================
VIEW: MATERIALS CREATE
============================================================================

Form untuk upload materi baru (PDF/video/link).

DATA YANG DITERIMA:
- $classroom : Model Classroom

FITUR:
- Upload file PDF (max 10MB)
- Upload file Video (max 50MB)
- Input URL external (YouTube, dll)
- Preview file sebelum submit
============================================================================
--}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Materi - {{ $classroom->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form method="POST" action="{{ route('classrooms.materials.store', $classroom) }}"
                    enctype="multipart/form-data" id="materialForm">
                    @csrf

                    {{-- Judul Materi --}}
                    <div class="mb-6">
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                            Judul Materi <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="Contoh: Pengenalan JavaScript" required>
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
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="Deskripsi singkat tentang materi ini...">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tipe Materi --}}
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Tipe Materi <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-3 gap-4">
                            <label class="relative">
                                <input type="radio" name="type" value="pdf"
                                    {{ old('type', 'pdf') === 'pdf' ? 'checked' : '' }} class="peer sr-only"
                                    id="type_pdf">
                                <div
                                    class="p-4 border-2 rounded-lg cursor-pointer text-center peer-checked:border-indigo-600 peer-checked:bg-indigo-50 hover:bg-gray-50">
                                    <div class="text-2xl mb-1">📄</div>
                                    <div class="text-sm font-medium">PDF</div>
                                </div>
                            </label>
                            <label class="relative">
                                <input type="radio" name="type" value="video"
                                    {{ old('type') === 'video' ? 'checked' : '' }} class="peer sr-only" id="type_video">
                                <div
                                    class="p-4 border-2 rounded-lg cursor-pointer text-center peer-checked:border-indigo-600 peer-checked:bg-indigo-50 hover:bg-gray-50">
                                    <div class="text-2xl mb-1">🎬</div>
                                    <div class="text-sm font-medium">Video</div>
                                </div>
                            </label>
                            <label class="relative">
                                <input type="radio" name="type" value="link"
                                    {{ old('type') === 'link' ? 'checked' : '' }} class="peer sr-only" id="type_link">
                                <div
                                    class="p-4 border-2 rounded-lg cursor-pointer text-center peer-checked:border-indigo-600 peer-checked:bg-indigo-50 hover:bg-gray-50">
                                    <div class="text-2xl mb-1">🔗</div>
                                    <div class="text-sm font-medium">Link</div>
                                </div>
                            </label>
                        </div>
                        @error('type')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- File Upload Section (PDF/Video) --}}
                    <div id="fileUploadSection" class="mb-6">
                        <label for="file" class="block text-sm font-medium text-gray-700 mb-2">
                            Upload File <span class="text-red-500">*</span>
                        </label>

                        {{-- Drop Zone --}}
                        <div id="dropZone"
                            class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-indigo-500 transition-colors cursor-pointer">
                            <div id="uploadPrompt">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                </svg>
                                <p class="mt-2 text-sm text-gray-600">
                                    <span class="font-medium text-indigo-600">Klik untuk upload</span> atau drag & drop
                                </p>
                                <p class="mt-1 text-xs text-gray-500" id="fileTypeHint">
                                    PDF max 10MB
                                </p>
                            </div>

                            {{-- Preview Section --}}
                            <div id="filePreview" class="hidden">
                                <div class="flex items-center justify-center gap-4">
                                    <div id="previewIcon" class="text-4xl">📄</div>
                                    <div class="text-left">
                                        <p id="fileName" class="font-medium text-gray-900"></p>
                                        <p id="fileSize" class="text-sm text-gray-500"></p>
                                    </div>
                                    <button type="button" id="removeFile" class="ml-4 text-red-600 hover:text-red-800">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                                {{-- PDF Preview --}}
                                <div id="pdfPreviewContainer" class="mt-4 hidden">
                                    <iframe id="pdfPreviewFrame" class="w-full h-64 border rounded-lg"></iframe>
                                </div>
                                {{-- Video Preview --}}
                                <div id="videoPreviewContainer" class="mt-4 hidden">
                                    <video id="videoPreviewPlayer" controls
                                        class="w-full max-h-64 rounded-lg"></video>
                                </div>
                            </div>
                        </div>

                        <input type="file" name="file" id="file" class="hidden" accept=".pdf">
                        @error('file')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- External URL Section (Link) --}}
                    <div id="linkSection" class="mb-6 hidden">
                        <label for="external_url" class="block text-sm font-medium text-gray-700 mb-2">
                            URL Link <span class="text-red-500">*</span>
                        </label>
                        <input type="url" name="external_url" id="external_url"
                            value="{{ old('external_url') }}"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="https://youtube.com/watch?v=...">
                        <p class="text-sm text-gray-500 mt-1">
                            Masukkan URL YouTube, Google Drive, atau website lain.
                        </p>
                        @error('external_url')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Order --}}
                    <div class="mb-6">
                        <label for="order" class="block text-sm font-medium text-gray-700 mb-2">
                            Urutan
                        </label>
                        <input type="number" name="order" id="order" value="{{ old('order', 0) }}"
                            class="w-32 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            min="0">
                        <p class="text-sm text-gray-500 mt-1">
                            Urutan tampil materi dalam kelas (0 = paling atas).
                        </p>
                    </div>

                    {{-- Publish Status --}}
                    <div class="mb-6">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_published" value="1" checked
                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                            <span class="ml-2 text-sm text-gray-700">Publikasikan materi</span>
                        </label>
                        <p class="text-sm text-gray-500 mt-1">
                            Materi yang tidak dipublikasikan tidak akan terlihat oleh siswa.
                        </p>
                    </div>

                    {{-- Submit Buttons --}}
                    <div class="flex gap-4">
                        <button type="submit" id="submitBtn"
                            class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed">
                            Simpan Materi
                        </button>
                        <a href="{{ route('classrooms.show', $classroom) }}"
                            class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                            Batal
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>

    {{-- JavaScript for Dynamic Form --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const typeRadios = document.querySelectorAll('input[name="type"]');
            const fileSection = document.getElementById('fileUploadSection');
            const linkSection = document.getElementById('linkSection');
            const fileInput = document.getElementById('file');
            const dropZone = document.getElementById('dropZone');
            const uploadPrompt = document.getElementById('uploadPrompt');
            const filePreview = document.getElementById('filePreview');
            const fileName = document.getElementById('fileName');
            const fileSize = document.getElementById('fileSize');
            const previewIcon = document.getElementById('previewIcon');
            const fileTypeHint = document.getElementById('fileTypeHint');
            const removeFileBtn = document.getElementById('removeFile');
            const pdfPreviewContainer = document.getElementById('pdfPreviewContainer');
            const pdfPreviewFrame = document.getElementById('pdfPreviewFrame');
            const videoPreviewContainer = document.getElementById('videoPreviewContainer');
            const videoPreviewPlayer = document.getElementById('videoPreviewPlayer');

            // Toggle sections based on type
            function updateSections() {
                const selectedType = document.querySelector('input[name="type"]:checked').value;

                if (selectedType === 'link') {
                    fileSection.classList.add('hidden');
                    linkSection.classList.remove('hidden');
                } else {
                    fileSection.classList.remove('hidden');
                    linkSection.classList.add('hidden');

                    // Update file input accept
                    if (selectedType === 'pdf') {
                        fileInput.accept = '.pdf';
                        fileTypeHint.textContent = 'PDF max 10MB';
                        previewIcon.textContent = '📄';
                    } else if (selectedType === 'video') {
                        fileInput.accept = '.mp4,.webm,.mov';
                        fileTypeHint.textContent = 'MP4, WebM, MOV max 50MB';
                        previewIcon.textContent = '🎬';
                    }
                }

                // Reset file selection when type changes
                resetFileInput();
            }

            // Format file size
            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }

            // Handle file selection
            function handleFileSelect(file) {
                if (!file) return;

                const selectedType = document.querySelector('input[name="type"]:checked').value;

                // Validate file type
                if (selectedType === 'pdf' && !file.type.includes('pdf')) {
                    alert('Please select a PDF file');
                    return;
                }
                if (selectedType === 'video' && !file.type.includes('video')) {
                    alert('Please select a video file');
                    return;
                }

                // Update UI
                uploadPrompt.classList.add('hidden');
                filePreview.classList.remove('hidden');
                fileName.textContent = file.name;
                fileSize.textContent = formatFileSize(file.size);

                // Show preview based on type
                pdfPreviewContainer.classList.add('hidden');
                videoPreviewContainer.classList.add('hidden');

                if (selectedType === 'pdf') {
                    previewIcon.textContent = '📄';
                    // PDF Preview
                    const fileURL = URL.createObjectURL(file);
                    pdfPreviewFrame.src = fileURL;
                    pdfPreviewContainer.classList.remove('hidden');
                } else if (selectedType === 'video') {
                    previewIcon.textContent = '🎬';
                    // Video Preview
                    const fileURL = URL.createObjectURL(file);
                    videoPreviewPlayer.src = fileURL;
                    videoPreviewContainer.classList.remove('hidden');
                }
            }

            // Reset file input
            function resetFileInput() {
                fileInput.value = '';
                uploadPrompt.classList.remove('hidden');
                filePreview.classList.add('hidden');
                pdfPreviewContainer.classList.add('hidden');
                videoPreviewContainer.classList.add('hidden');
                pdfPreviewFrame.src = '';
                videoPreviewPlayer.src = '';
            }

            // Event listeners
            typeRadios.forEach(radio => {
                radio.addEventListener('change', updateSections);
            });

            // Click to upload
            dropZone.addEventListener('click', function(e) {
                if (e.target !== removeFileBtn && !removeFileBtn.contains(e.target)) {
                    fileInput.click();
                }
            });

            // File input change
            fileInput.addEventListener('change', function() {
                if (this.files.length > 0) {
                    handleFileSelect(this.files[0]);
                }
            });

            // Drag and drop
            dropZone.addEventListener('dragover', function(e) {
                e.preventDefault();
                dropZone.classList.add('border-indigo-500', 'bg-indigo-50');
            });

            dropZone.addEventListener('dragleave', function(e) {
                e.preventDefault();
                dropZone.classList.remove('border-indigo-500', 'bg-indigo-50');
            });

            dropZone.addEventListener('drop', function(e) {
                e.preventDefault();
                dropZone.classList.remove('border-indigo-500', 'bg-indigo-50');

                if (e.dataTransfer.files.length > 0) {
                    fileInput.files = e.dataTransfer.files;
                    handleFileSelect(e.dataTransfer.files[0]);
                }
            });

            // Remove file button
            removeFileBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                resetFileInput();
            });

            // Initialize
            updateSections();
        });
    </script>
</x-app-layout>
