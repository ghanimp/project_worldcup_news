

<?php $__env->startSection('header_title'); ?>
    <h2 class="font-headline-md text-headline-md text-primary uppercase">Edit Klasemen</h2>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header_desc'); ?>
    <p class="font-body-md text-body-md text-outline">Update statistik tim untuk klasemen grup World Cup 2026.</p>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="grid grid-cols-12 gap-6">
        <!-- Form Utama -->
        <div class="col-span-12 lg:col-span-8 bg-black border border-outline-variant p-5 md:p-8 relative rounded-xl">
            <!-- Accent Corner -->
            <div class="absolute top-0 right-0 w-12 h-12 md:w-16 md:h-16 border-t-4 border-r-4 border-tertiary"></div>

            <form action="<?php echo e(route('klasemen.update', $klasemen->id)); ?>" method="POST" class="space-y-6 md:space-y-8">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-6">
                    <!-- Tim -->
                    <div>
                        <label
                            class="block font-label-bold text-on-surface-variant uppercase text-xs md:text-sm mb-1 md:mb-2">Tim</label>
                        <input type="text" name="team" value="<?php echo e(old('team', $klasemen->team)); ?>"
                            class="w-full bg-surface-container border-b-2 border-outline focus:border-tertiary outline-none py-2 md:py-3 px-3 md:px-4 text-sm md:text-base transition-all rounded-md">
                    </div>
                    <!-- Grup -->
                    <div>
                        <label
                            class="block font-label-bold text-on-surface-variant uppercase text-xs md:text-sm mb-1 md:mb-2">Grup</label>
                        <select name="group_name"
                            class="w-full bg-surface-container border-b-2 border-outline focus:border-tertiary outline-none py-2 md:py-3 px-3 md:px-4 text-sm md:text-base transition-all rounded-md">
                            <option value="A" <?php echo e($klasemen->group_name == 'A' ? 'selected' : ''); ?>>Grup A</option>
                            <option value="B" <?php echo e($klasemen->group_name == 'B' ? 'selected' : ''); ?>>Grup B</option>
                            <option value="C" <?php echo e($klasemen->group_name == 'C' ? 'selected' : ''); ?>>Grup C</option>
                            <option value="D" <?php echo e($klasemen->group_name == 'D' ? 'selected' : ''); ?>>Grup D</option>
                            <option value="E" <?php echo e($klasemen->group_name == 'E' ? 'selected' : ''); ?>>Grup E</option>
                            <option value="F" <?php echo e($klasemen->group_name == 'F' ? 'selected' : ''); ?>>Grup F</option>
                            <option value="G" <?php echo e($klasemen->group_name == 'G' ? 'selected' : ''); ?>>Grup G</option>
                            <option value="H" <?php echo e($klasemen->group_name == 'H' ? 'selected' : ''); ?>>Grup H</option>
                            <option value="I" <?php echo e($klasemen->group_name == 'I' ? 'selected' : ''); ?>>Grup I</option>
                            <option value="J" <?php echo e($klasemen->group_name == 'J' ? 'selected' : ''); ?>>Grup J</option>
                            <option value="K" <?php echo e($klasemen->group_name == 'K' ? 'selected' : ''); ?>>Grup K</option>
                            <option value="L" <?php echo e($klasemen->group_name == 'L' ? 'selected' : ''); ?>>Grup L</option>
                            <option value="32 Besar" <?php echo e($klasemen->group_name == '32 Besar' ? 'selected' : ''); ?>>32 Besar
                            </option>
                            <option value="16 Besar" <?php echo e($klasemen->group_name == '16 Besar' ? 'selected' : ''); ?>>16 Besar
                            </option>
                            <option value="Perempat Final" <?php echo e($klasemen->group_name == 'Perempat Final' ? 'selected' : ''); ?>>
                                Perempat Final</option>
                            <option value="Semifinal" <?php echo e($klasemen->group_name == 'Semifinal' ? 'selected' : ''); ?>>Semifinal
                            </option>
                            <option value="Perebutan Tempat Ketiga" <?php echo e($klasemen->group_name == 'Perebutan Tempat Ketiga' ? 'selected' : ''); ?>>Perebutan Tempat Ketiga</option>
                            <option value="Final" <?php echo e($klasemen->group_name == 'Final' ? 'selected' : ''); ?>>Final</option>
                        </select>
                    </div>
                </div>

                <!-- Statistik Utama (Main, Menang, Seri, Kalah) -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4">
                    <div>
                        <label
                            class="block font-label-bold text-on-surface-variant uppercase text-[10px] md:text-xs mb-1">Main</label>
                        <input type="number" name="played" id="played" value="<?php echo e(old('played', $klasemen->played)); ?>"
                            class="w-full bg-black border-2 border-outline-variant focus:border-tertiary outline-none py-2 md:py-4 px-1 text-center text-lg md:text-headline-md rounded">
                    </div>
                    <div>
                        <label
                            class="block font-label-bold text-on-surface-variant uppercase text-[10px] md:text-xs mb-1">Menang</label>
                        <input type="number" name="win" id="win" value="<?php echo e(old('win', $klasemen->win)); ?>"
                            class="w-full bg-black border-2 border-outline-variant focus:border-tertiary outline-none py-2 md:py-4 px-1 text-center text-lg md:text-headline-md rounded">
                    </div>
                    <div>
                        <label
                            class="block font-label-bold text-on-surface-variant uppercase text-[10px] md:text-xs mb-1">Seri</label>
                        <input type="number" name="draw" id="draw" value="<?php echo e(old('draw', $klasemen->draw)); ?>"
                            class="w-full bg-black border-2 border-outline-variant focus:border-tertiary outline-none py-2 md:py-4 px-1 text-center text-lg md:text-headline-md rounded">
                    </div>
                    <div>
                        <label
                            class="block font-label-bold text-on-surface-variant uppercase text-[10px] md:text-xs mb-1">Kalah</label>
                        <input type="number" name="loss" id="loss" value="<?php echo e(old('loss', $klasemen->loss)); ?>"
                            class="w-full bg-black border-2 border-outline-variant focus:border-tertiary outline-none py-2 md:py-4 px-1 text-center text-lg md:text-headline-md rounded">
                    </div>
                </div>

                <!-- Gol Masuk & Kemasukan -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-6">
                    <div>
                        <label
                            class="block font-label-bold text-on-surface-variant uppercase text-xs md:text-sm mb-1 md:mb-2">Gol
                            Masuk</label>
                        <input type="number" name="goals_for" id="goals_for"
                            value="<?php echo e(old('goals_for', $klasemen->goals_for)); ?>"
                            class="w-full bg-surface-container border-b-2 border-outline focus:border-tertiary outline-none py-2 md:py-3 px-3 text-sm md:text-base transition-all rounded-md">
                    </div>
                    <div>
                        <label
                            class="block font-label-bold text-on-surface-variant uppercase text-xs md:text-sm mb-1 md:mb-2">Gol
                            Kemasukan</label>
                        <input type="number" name="goals_against" id="goals_against"
                            value="<?php echo e(old('goals_against', $klasemen->goals_against)); ?>"
                            class="w-full bg-surface-container border-b-2 border-outline focus:border-tertiary outline-none py-2 md:py-3 px-3 text-sm md:text-base transition-all rounded-md">
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex flex-col sm:flex-row gap-3 md:gap-4 pt-4">
                    <button type="submit"
                        class="flex-1 bg-tertiary text-black font-label-bold uppercase py-3 md:py-4 hover:bg-tertiary-fixed transition-all active:scale-95 rounded-lg text-sm md:text-base">
                        Simpan Perubahan
                    </button>
                    <a href="<?php echo e(route('klasemen.index')); ?>"
                        class="flex-1 text-center border-2 border-tertiary text-tertiary font-label-bold uppercase py-3 md:py-4 hover:bg-tertiary hover:text-black transition-all active:scale-95 rounded-lg text-sm md:text-base">
                        Batal
                    </a>
                </div>
            </form>
        </div>

        <!-- Sidebar Preview & Info -->
        <div class="col-span-12 lg:col-span-4 space-y-6">
            <!-- Preview Card -->
            <div
                class="bg-surface-container-high p-5 md:p-6 border-t-4 border-tertiary rounded-xl relative overflow-hidden">
                <h3 class="font-headline-md text-xl md:text-headline-md uppercase mb-4 md:mb-6">Pratinjau</h3>
                <div class="space-y-3 md:space-y-4">
                    <div class="flex justify-between items-center border-b border-outline-variant pb-2">
                        <span class="font-body-md text-on-surface-variant text-sm md:text-base">Poin</span>
                        <span id="preview_points"
                            class="font-headline-md text-tertiary text-lg md:text-2xl"><?php echo e($klasemen->points); ?></span>
                    </div>
                    <div class="flex justify-between items-center border-b border-outline-variant pb-2">
                        <span class="font-body-md text-on-surface-variant text-sm md:text-base">Selisih Gol</span>
                        <span id="preview_gd"
                            class="font-headline-md text-on-surface text-lg md:text-2xl"><?php echo e($klasemen->goal_difference); ?></span>
                    </div>
                </div>
            </div>

            <!-- Petunjuk Pengisian -->
            <div class="bg-black border-2 border-outline-variant p-5 md:p-6 rounded-xl">
                <div class="flex items-center gap-2 mb-3 md:mb-4">
                    <span class="material-symbols-outlined text-tertiary text-sm md:text-base">info</span>
                    <h4 class="font-label-bold text-on-surface uppercase text-xs md:text-sm">Petunjuk Pengisian</h4>
                </div>
                <ul class="space-y-2 md:space-y-3 font-body-md text-on-surface-variant text-xs md:text-sm">
                    <li class="flex gap-2 md:gap-3"><span class="text-tertiary font-bold">01.</span> Pastikan jumlah 'Main'
                        = Menang + Seri + Kalah.</li>
                    <li class="flex gap-2 md:gap-3"><span class="text-tertiary font-bold">02.</span> Poin dihitung otomatis:
                        (Menang × 3) + (Seri × 1).</li>
                    <li class="flex gap-2 md:gap-3"><span class="text-tertiary font-bold">03.</span> Selisih Gol = Gol Masuk
                        - Gol Kemasukan.</li>
                    <li class="flex gap-2 md:gap-3"><span class="text-tertiary font-bold">04.</span> Data akan langsung
                        update ke halaman publik.</li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        function updatePreview() {
            const win = parseInt(document.getElementById('win').value) || 0;
            const draw = parseInt(document.getElementById('draw').value) || 0;
            const goals_for = parseInt(document.getElementById('goals_for').value) || 0;
            const goals_against = parseInt(document.getElementById('goals_against').value) || 0;
            const points = (win * 3) + (draw * 1);
            const gd = goals_for - goals_against;
            document.getElementById('preview_points').innerText = points;
            document.getElementById('preview_gd').innerText = gd;
        }
        ['win', 'draw', 'goals_for', 'goals_against'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.addEventListener('input', updatePreview);
        });
        updatePreview();
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\worldcup_news\resources\views/klasemen/edit.blade.php ENDPATH**/ ?>