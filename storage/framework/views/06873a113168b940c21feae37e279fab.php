

<?php $__env->startSection('header_title'); ?>
    <h2 class="font-headline-md text-headline-md text-primary uppercase">Edit Pertandingan</h2>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header_desc'); ?>
    <p class="font-body-md text-body-md text-outline">Perbarui informasi pertandingan, tim, grup, stadion, jadwal.</p>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="grid grid-cols-12 gap-6">
        <!-- Form Utama -->
        <div class="col-span-12 lg:col-span-8 bg-black border border-outline-variant p-5 md:p-8 relative rounded-xl">
            <div class="absolute top-0 right-0 w-12 h-12 md:w-16 md:h-16 border-t-4 border-r-4 border-tertiary"></div>

            <form action="<?php echo e(route('pertandingan.update', $pertandingan->id)); ?>" method="POST"
                class="space-y-6 md:space-y-8">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-6">
                    <!-- Tim A -->
                    <div>
                        <label class="block font-label-bold text-on-surface-variant uppercase text-xs md:text-sm mb-1">Tim
                            A</label>
                        <input type="text" name="team_a" value="<?php echo e(old('team_a', $pertandingan->team_a)); ?>"
                            class="w-full bg-surface-container border-b-2 border-outline focus:border-tertiary outline-none py-2 md:py-3 px-3 md:px-4 text-sm md:text-base rounded-md">
                    </div>
                    <!-- Tim B -->
                    <div>
                        <label class="block font-label-bold text-on-surface-variant uppercase text-xs md:text-sm mb-1">Tim
                            B</label>
                        <input type="text" name="team_b" value="<?php echo e(old('team_b', $pertandingan->team_b)); ?>"
                            class="w-full bg-surface-container border-b-2 border-outline focus:border-tertiary outline-none py-2 md:py-3 px-3 md:px-4 text-sm md:text-base rounded-md">
                    </div>
                    <!-- Grup / Babak -->
                    <div>
                        <label class="block font-label-bold text-on-surface-variant uppercase text-xs md:text-sm mb-1">Grup
                            / Babak</label>
                        <input type="text" name="group_name" value="<?php echo e(old('group_name', $pertandingan->group_name)); ?>"
                            class="w-full bg-surface-container border-b-2 border-outline focus:border-tertiary outline-none py-2 md:py-3 px-3 md:px-4 text-sm md:text-base rounded-md">
                    </div>
                    <!-- Stadion -->
                    <div>
                        <label
                            class="block font-label-bold text-on-surface-variant uppercase text-xs md:text-sm mb-1">Stadion</label>
                        <input type="text" name="stadium" value="<?php echo e(old('stadium', $pertandingan->stadium)); ?>"
                            class="w-full bg-surface-container border-b-2 border-outline focus:border-tertiary outline-none py-2 md:py-3 px-3 md:px-4 text-sm md:text-base rounded-md">
                    </div>
                    <!-- Tanggal -->
                    <div>
                        <label
                            class="block font-label-bold text-on-surface-variant uppercase text-xs md:text-sm mb-1">Tanggal</label>
                        <input type="date" name="match_date" value="<?php echo e(old('match_date', $pertandingan->match_date)); ?>"
                            class="w-full bg-surface-container border-b-2 border-outline focus:border-tertiary outline-none py-2 md:py-3 px-3 md:px-4 text-sm md:text-base rounded-md [color-scheme:dark]">
                    </div>
                    <!-- Jam -->
                    <div>
                        <label
                            class="block font-label-bold text-on-surface-variant uppercase text-xs md:text-sm mb-1">Jam</label>
                        <input type="time" name="match_time" value="<?php echo e(old('match_time', $pertandingan->match_time)); ?>"
                            class="w-full bg-surface-container border-b-2 border-outline focus:border-tertiary outline-none py-2 md:py-3 px-3 md:px-4 text-sm md:text-base rounded-md [color-scheme:dark]">
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex flex-col sm:flex-row gap-3 md:gap-4 pt-4">
                    <button type="submit"
                        class="flex-1 bg-tertiary text-black font-label-bold uppercase py-3 md:py-4 hover:bg-tertiary-fixed transition-all active:scale-95 rounded-lg text-sm md:text-base">
                        Simpan Perubahan
                    </button>
                    <a href="<?php echo e(route('pertandingan.index')); ?>"
                        class="flex-1 text-center border-2 border-tertiary text-tertiary font-label-bold uppercase py-3 md:py-4 hover:bg-tertiary hover:text-black transition-all active:scale-95 rounded-lg text-sm md:text-base">
                        Batal
                    </a>
                </div>
            </form>
        </div>

        <!-- Sidebar Preview & Info -->
        <div class="col-span-12 lg:col-span-4 space-y-6">
            <!-- Preview Card -->
            <div class="bg-surface-container-high border border-outline-variant p-5 md:p-6 rounded-xl">
                <div class="absolute top-0 right-0 p-2">
                    <div
                        class="bg-tertiary text-on-tertiary font-label-bold text-[10px] md:text-xs px-2 py-0.5 md:py-1 uppercase rounded">
                        Preview</div>
                </div>
                <h3 class="font-headline-md text-lg md:text-headline-md uppercase mb-4">Pratinjau</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex-1 text-center">
                            <div
                                class="w-12 h-12 md:w-16 md:h-16 bg-surface-container-highest mx-auto flex items-center justify-center rounded-full">
                                <span class="material-symbols-outlined text-2xl md:text-4xl">flag</span>
                            </div>
                            <p class="font-label-bold uppercase text-xs md:text-sm truncate"><?php echo e($pertandingan->team_a); ?></p>
                        </div>
                        <div class="font-headline-md text-tertiary text-base md:text-2xl">VS</div>
                        <div class="flex-1 text-center">
                            <div
                                class="w-12 h-12 md:w-16 md:h-16 bg-surface-container-highest mx-auto flex items-center justify-center rounded-full">
                                <span class="material-symbols-outlined text-2xl md:text-4xl">flag</span>
                            </div>
                            <p class="font-label-bold uppercase text-xs md:text-sm truncate"><?php echo e($pertandingan->team_b); ?></p>
                        </div>
                    </div>
                    <div class="border-t border-outline-variant pt-3 space-y-1 md:space-y-2">
                        <div class="flex items-center gap-2 text-on-surface-variant text-xs md:text-sm">
                            <span class="material-symbols-outlined text-sm">stadium</span>
                            <span class="font-body-md truncate"><?php echo e($pertandingan->stadium); ?></span>
                        </div>
                        <div class="flex items-center gap-2 text-on-surface-variant text-xs md:text-sm">
                            <span class="material-symbols-outlined text-sm">calendar_month</span>
                            <span
                                class="font-body-md"><?php echo e(\Carbon\Carbon::parse($pertandingan->match_date)->translatedFormat('d M Y')); ?></span>
                        </div>
                        <div class="flex items-center gap-2 text-on-surface-variant text-xs md:text-sm">
                            <span class="material-symbols-outlined text-sm">schedule</span>
                            <span class="font-body-md"><?php echo e(\Carbon\Carbon::parse($pertandingan->match_time)->format('H:i')); ?>

                                WIB</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informasi Tambahan -->
            <div class="bg-black border-2 border-outline-variant p-5 md:p-6 rounded-xl">
                <div class="flex items-center gap-2 mb-3">
                    <span class="material-symbols-outlined text-tertiary text-sm">info</span>
                    <h4 class="font-label-bold text-on-surface uppercase text-xs md:text-sm">Informasi</h4>
                </div>
                <ul class="space-y-2 text-on-surface-variant text-xs md:text-sm">
                    <li class="flex gap-2">• Pastikan data pertandingan sesuai jadwal resmi.</li>
                    <li class="flex gap-2">• Perubahan akan langsung tampil di halaman publik.</li>
                </ul>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\worldcup_news\resources\views/pertandingan/edit.blade.php ENDPATH**/ ?>