@extends('layouts.admin')

@section('header_title')
    <h2 class="font-headline-md text-headline-md text-primary uppercase">Tambah Berita</h2>
@endsection

@section('header_desc')
    <p class="font-body-md text-body-md text-outline">Buat berita baru untuk World Cup 2026.</p>
@endsection

@section('content')
    <div class="space-y-6 md:space-y-8">
        @if ($errors->any())
            <div class="bg-red-500/20 p-3 md:p-4 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li class="text-red-400 text-xs md:text-sm">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('news.store') }}" method="POST" enctype="multipart/form-data"
            class="grid grid-cols-12 gap-5 md:gap-6">
            @csrf

            <!-- Left Column: Main Content -->
            <div class="col-span-12 lg:col-span-8 space-y-5 md:space-y-6">
                <!-- Judul Berita -->
                <div class="bg-surface-container p-5 md:p-6 rounded-xl border-l-4 border-secondary">
                    <label
                        class="block font-label-bold text-label-bold text-secondary uppercase mb-2 md:mb-3 tracking-widest text-xs md:text-sm"
                        for="title">Judul Berita</label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}"
                        class="w-full bg-background border-2 border-outline-variant rounded-lg p-3 md:p-4 font-headline-md text-lg md:text-headline-md text-on-background focus:border-tertiary focus:ring-1 focus:ring-tertiary transition-all"
                        placeholder="Masukkan judul headline...">
                    @error('title') <p class="text-error text-xs md:text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Isi Berita -->
                <div class="bg-surface-container p-5 md:p-6 rounded-xl border-l-4 border-tertiary">
                    <label
                        class="block font-label-bold text-label-bold text-tertiary uppercase mb-2 md:mb-3 tracking-widest text-xs md:text-sm"
                        for="content">Isi Berita</label>
                    <textarea name="content" id="content" rows="10 md:rows-12"
                        class="w-full bg-background border-2 border-outline-variant rounded-lg p-3 md:p-4 font-body-md text-sm md:text-body-md text-on-background focus:border-tertiary focus:ring-1 focus:ring-tertiary transition-all resize-none"
                        placeholder="Tulis narasi berita di sini...">{{ old('content') }}</textarea>
                    @error('content') <p class="text-error text-xs md:text-sm mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Right Column: Meta & Actions -->
            <div class="col-span-12 lg:col-span-4 space-y-5 md:space-y-6">
                <!-- Upload Gambar -->
                <div
                    class="bg-surface-container-high p-5 md:p-6 rounded-xl border border-outline-variant relative overflow-hidden">
                    <div
                        class="absolute top-0 right-0 p-1 md:p-2 bg-secondary text-on-secondary font-label-bold text-[8px] md:text-[10px] uppercase rounded-bl-lg">
                        Image Asset</div>
                    <label
                        class="block font-label-bold text-label-bold text-on-surface uppercase mb-3 md:mb-4 text-xs md:text-sm">Upload
                        Gambar</label>
                    <div class="aspect-video bg-background border-2 border-dashed border-outline-variant rounded-lg flex flex-col items-center justify-center relative group hover:border-tertiary transition-colors"
                        id="dropzone">
                        <span
                            class="material-symbols-outlined text-tertiary text-3xl md:text-5xl mb-1 md:mb-2">cloud_upload</span>
                        <p class="font-label-bold text-on-surface-variant text-xs md:text-sm">Klik atau drag & drop gambar
                        </p>
                        <p class="text-[8px] md:text-[10px] text-outline mt-1 uppercase">Recommended: 1920x1080px (MAX 5MB)
                        </p>
                        <input type="file" name="image" id="image" accept="image/*"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    </div>
                    <div id="image-preview" class="mt-3 hidden">
                        <img class="w-full rounded-lg border border-outline-variant" id="preview-img">
                    </div>
                    @error('image') <p class="text-error text-xs md:text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Meta Info -->
                <div class="bg-surface-container p-5 md:p-6 rounded-xl border-t-4 border-primary">
                    <div class="space-y-4 md:space-y-5">
                        <div>
                            <label
                                class="block font-label-bold text-label-bold text-primary uppercase mb-1 md:mb-2 text-xs md:text-sm"
                                for="author">Penulis</label>
                            <div
                                class="flex items-center bg-background border border-outline-variant rounded-lg p-2 md:p-3">
                                <span
                                    class="material-symbols-outlined text-outline-variant mr-2 text-sm md:text-base">edit_note</span>
                                <input type="text" name="author" id="author" value="{{ old('author') }}"
                                    class="bg-transparent border-none focus:ring-0 w-full text-on-background text-sm md:text-base"
                                    placeholder="Nama penulis">
                            </div>
                            @error('author') <p class="text-error text-xs md:text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label
                                class="block font-label-bold text-label-bold text-primary uppercase mb-1 md:mb-2 text-xs md:text-sm"
                                for="published_at">Tanggal Terbit</label>
                            <div
                                class="flex items-center bg-background border border-outline-variant rounded-lg p-2 md:p-3">
                                <span
                                    class="material-symbols-outlined text-outline-variant mr-2 text-sm md:text-base">calendar_today</span>
                                <input type="date" name="published_at" id="published_at"
                                    value="{{ old('published_at', date('Y-m-d')) }}"
                                    class="bg-transparent border-none focus:ring-0 w-full text-on-background text-sm md:text-base [color-scheme:dark]">
                            </div>
                            @error('published_at') <p class="text-error text-xs md:text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="grid grid-cols-2 gap-3 md:gap-4">
                    <a href="{{ route('news.index') }}"
                        class="border-2 border-secondary p-3 md:p-4 font-label-bold text-secondary uppercase rounded-lg hover:bg-secondary hover:text-on-secondary transition-all flex items-center justify-center gap-1 md:gap-2 active:scale-95 text-xs md:text-sm">
                        <span class="material-symbols-outlined text-sm md:text-base">close</span>
                        Batal
                    </a>
                    <button type="submit"
                        class="bg-tertiary p-3 md:p-4 font-label-bold text-on-tertiary uppercase rounded-lg hover:bg-tertiary-fixed transition-all flex items-center justify-center gap-1 md:gap-2 active:scale-95 shadow-[0_0_15px_rgba(99,223,111,0.3)] text-xs md:text-sm">
                        <span class="material-symbols-outlined text-sm md:text-base">publish</span>
                        Publish
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        const dropzone = document.getElementById('dropzone');
        const imageInput = document.getElementById('image');
        const imagePreview = document.getElementById('image-preview');
        const previewImg = document.getElementById('preview-img');

        dropzone.addEventListener('click', (e) => {
            if (e.target === imageInput) return;
            imageInput.click();
        });

        dropzone.addEventListener('dragover', (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.add('border-tertiary', 'bg-surface-container-highest');
        });

        dropzone.addEventListener('dragleave', (e) => {
            e.stopPropagation();
            dropzone.classList.remove('border-tertiary', 'bg-surface-container-highest');
        });

        dropzone.addEventListener('drop', (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.remove('border-tertiary', 'bg-surface-container-highest');
            const file = e.dataTransfer.files[0];
            if (file && file.type.startsWith('image/')) {
                const dt = new DataTransfer();
                dt.items.add(file);
                imageInput.files = dt.files;
                showPreview(file);
            }
        });

        imageInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                showPreview(this.files[0]);
            }
        });

        function showPreview(file) {
            const reader = new FileReader();
            reader.onload = (e) => {
                previewImg.src = e.target.result;
                imagePreview.classList.remove('hidden');
                dropzone.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    </script>
@endpush