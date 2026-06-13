

<?php $__env->startSection('header_title'); ?>
    <h2 class="font-headline-md text-headline-md text-primary uppercase">Tambah Berita</h2>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header_desc'); ?>
    <p class="font-body-md text-body-md text-outline">Buat berita baru untuk World Cup 2026.</p>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6 md:space-y-8">
        <?php if($errors->any()): ?>
            <div class="bg-red-500/20 p-3 md:p-4 rounded mb-4">
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="text-red-400 text-xs md:text-sm"><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('news.store')); ?>" method="POST" enctype="multipart/form-data"
            class="grid grid-cols-12 gap-5 md:gap-6">
            <?php echo csrf_field(); ?>

            <!-- Left Column: Main Content -->
            <div class="col-span-12 lg:col-span-8 space-y-5 md:space-y-6">
                <!-- Judul Berita -->
                <div class="bg-surface-container p-5 md:p-6 rounded-xl border-l-4 border-secondary">
                    <label
                        class="block font-label-bold text-label-bold text-secondary uppercase mb-2 md:mb-3 tracking-widest text-xs md:text-sm"
                        for="title">Judul Berita</label>
                    <input type="text" name="title" id="title" value="<?php echo e(old('title')); ?>"
                        class="w-full bg-background border-2 border-outline-variant rounded-lg p-3 md:p-4 font-headline-md text-lg md:text-headline-md text-on-background focus:border-tertiary focus:ring-1 focus:ring-tertiary transition-all"
                        placeholder="Masukkan judul headline...">
                    <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-error text-xs md:text-sm mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Isi Berita -->
                <div class="bg-surface-container p-5 md:p-6 rounded-xl border-l-4 border-tertiary">
                    <label
                        class="block font-label-bold text-label-bold text-tertiary uppercase mb-2 md:mb-3 tracking-widest text-xs md:text-sm"
                        for="content">Isi Berita</label>
                    <textarea name="content" id="content" rows="10 md:rows-12"
                        class="w-full bg-background border-2 border-outline-variant rounded-lg p-3 md:p-4 font-body-md text-sm md:text-body-md text-on-background focus:border-tertiary focus:ring-1 focus:ring-tertiary transition-all resize-none"
                        placeholder="Tulis narasi berita di sini..."><?php echo e(old('content')); ?></textarea>
                    <?php $__errorArgs = ['content'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-error text-xs md:text-sm mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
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
                    <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-error text-xs md:text-sm mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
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
                                <input type="text" name="author" id="author" value="<?php echo e(old('author')); ?>"
                                    class="bg-transparent border-none focus:ring-0 w-full text-on-background text-sm md:text-base"
                                    placeholder="Nama penulis">
                            </div>
                            <?php $__errorArgs = ['author'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-error text-xs md:text-sm mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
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
                                    value="<?php echo e(old('published_at', date('Y-m-d'))); ?>"
                                    class="bg-transparent border-none focus:ring-0 w-full text-on-background text-sm md:text-base [color-scheme:dark]">
                            </div>
                            <?php $__errorArgs = ['published_at'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-error text-xs md:text-sm mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="grid grid-cols-2 gap-3 md:gap-4">
                    <a href="<?php echo e(route('news.index')); ?>"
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
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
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
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\worldcup_news\resources\views/news/create.blade.php ENDPATH**/ ?>