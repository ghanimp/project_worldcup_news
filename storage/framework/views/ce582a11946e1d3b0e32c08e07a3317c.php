

<?php $__env->startSection('header_title'); ?>
    <h2 class="font-headline-md text-headline-md text-primary uppercase">Tambah Tim ke Klasemen</h2>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header_desc'); ?>
    <p class="font-body-md text-body-md text-outline">Masukkan data tim baru, grup, dan statistik awal.</p>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="grid grid-cols-12 gap-6">
        <!-- Form Utama -->
        <div class="col-span-12 lg:col-span-8 bg-black border border-outline-variant p-5 md:p-8 relative rounded-xl">
            <div class="absolute top-0 right-0 w-12 h-12 md:w-16 md:h-16 border-t-4 border-r-4 border-tertiary"></div>

            <form action="<?php echo e(route('klasemen.store')); ?>" method="POST" class="space-y-6 md:space-y-8">
                <?php echo csrf_field(); ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-6">
                    <div>
                        <label
                            class="block font-label-bold text-on-surface-variant uppercase text-xs md:text-sm mb-1 md:mb-2">Nama
                            Tim</label>
                        <input type="text" name="team" id="team" value="<?php echo e(old('team')); ?>"
                            class="w-full bg-surface-container border-b-2 border-outline focus:border-tertiary outline-none py-2 md:py-3 px-3 md:px-4 text-sm md:text-base rounded-md">
                    </div>
                    <div>
                        <label
                            class="block font-label-bold text-on-surface-variant uppercase text-xs md:text-sm mb-1 md:mb-2">Grup</label>
                        <select name="group_name" id="group_name"
                            class="w-full bg-surface-container border-b-2 border-outline focus:border-tertiary outline-none py-2 md:py-3 px-3 md:px-4 text-sm md:text-base rounded-md">
                            <option value="">Pilih Grup</option>
                            <option value="A">Grup A</option>
                            <option value="B">Grup B</option>
                            <option value="C">Grup C</option>
                            <option value="D">Grup D</option>
                            <option value="E">Grup E</option>
                            <option value="F">Grup F</option>
                            <option value="G">Grup G</option>
                            <option value="H">Grup H</option>
                            <option value="I">Grup I</option>
                            <option value="J">Grup J</option>
                            <option value="K">Grup K</option>
                            <option value="L">Grup L</option>
                            <option value="32 Besar">32 Besar</option>
                            <option value="16 Besar">16 Besar</option>
                            <option value="Perempat Final">Perempat Final</option>
                            <option value="Semifinal">Semifinal</option>
                            <option value="Perebutan Tempat Ketiga">Perebutan Tempat Ketiga</option>
                            <option value="Final">Final</option>
                        </select>
                    </div>
                </div>

                <!-- Statistik -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4">
                    <div><label class="block text-[10px] md:text-xs uppercase mb-1">Main</label><input type="number"
                            name="played" id="played" value="0"
                            class="w-full bg-black border-2 border-outline-variant focus:border-tertiary outline-none py-2 md:py-4 text-center text-lg md:text-headline-md rounded">
                    </div>
                    <div><label class="block text-[10px] md:text-xs uppercase mb-1">Menang</label><input type="number"
                            name="win" id="win" value="0"
                            class="w-full bg-black border-2 border-outline-variant focus:border-tertiary outline-none py-2 md:py-4 text-center text-lg md:text-headline-md rounded">
                    </div>
                    <div><label class="block text-[10px] md:text-xs uppercase mb-1">Seri</label><input type="number"
                            name="draw" id="draw" value="0"
                            class="w-full bg-black border-2 border-outline-variant focus:border-tertiary outline-none py-2 md:py-4 text-center text-lg md:text-headline-md rounded">
                    </div>
                    <div><label class="block text-[10px] md:text-xs uppercase mb-1">Kalah</label><input type="number"
                            name="loss" id="loss" value="0"
                            class="w-full bg-black border-2 border-outline-variant focus:border-tertiary outline-none py-2 md:py-4 text-center text-lg md:text-headline-md rounded">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-6">
                    <div><label class="block text-xs md:text-sm uppercase mb-1">Gol Masuk</label><input type="number"
                            name="goals_for" id="goals_for" value="0"
                            class="w-full bg-surface-container border-b-2 border-outline focus:border-tertiary outline-none py-2 md:py-3 px-3 text-sm md:text-base rounded-md">
                    </div>
                    <div><label class="block text-xs md:text-sm uppercase mb-1">Gol Kemasukan</label><input type="number"
                            name="goals_against" id="goals_against" value="0"
                            class="w-full bg-surface-container border-b-2 border-outline focus:border-tertiary outline-none py-2 md:py-3 px-3 text-sm md:text-base rounded-md">
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 md:gap-4 pt-4">
                    <button type="submit"
                        class="flex-1 bg-tertiary text-black font-label-bold uppercase py-3 md:py-4 hover:bg-tertiary-fixed transition-all active:scale-95 rounded-lg text-sm md:text-base">Simpan
                        Tim</button>
                    <a href="<?php echo e(route('klasemen.index')); ?>"
                        class="flex-1 text-center border-2 border-tertiary text-tertiary font-label-bold uppercase py-3 md:py-4 hover:bg-tertiary hover:text-black transition-all active:scale-95 rounded-lg text-sm md:text-base">Batal</a>
                </div>
            </form>
        </div>

        <!-- Sidebar Preview -->
        <div class="col-span-12 lg:col-span-4 space-y-6">
            <div class="bg-surface-container-high p-5 md:p-6 border-t-4 border-tertiary rounded-xl">
                <h3 class="font-headline-md text-xl md:text-headline-md uppercase mb-4">Pratinjau</h3>
                <div class="space-y-3">
                    <div class="flex justify-between border-b pb-2"><span class="text-sm md:text-base">Tim</span><span
                            id="preview-team" class="text-tertiary font-bold">-</span></div>
                    <div class="flex justify-between border-b pb-2"><span class="text-sm md:text-base">Grup</span><span
                            id="preview-group">-</span></div>
                    <div class="flex justify-between border-b pb-2"><span class="text-sm md:text-base">Selisih
                            Gol</span><span id="preview-gd">0</span></div>
                    <div class="flex justify-between"><span class="text-sm md:text-base">Poin</span><span
                            id="preview-points" class="bg-tertiary px-3 py-1 rounded-full font-bold">0</span></div>
                </div>
            </div>
            <div class="bg-black border-2 border-outline-variant p-5 md:p-6 rounded-xl">
                <div class="flex items-center gap-2 mb-3"><span class="material-symbols-outlined text-tertiary">info</span>
                    <h4 class="font-label-bold uppercase text-xs md:text-sm">Petunjuk</h4>
                </div>
                <ul class="space-y-2 text-xs md:text-sm">
                    <li>• Poin otomatis: (Menang×3)+(Seri×1)</li>
                    <li>• Selisih gol = Gol Masuk - Gol Kemasukan</li>
                    <li>• Pastikan Main = Menang+Seri+Kalah</li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        const team = document.getElementById('team');
        const groupName = document.getElementById('group_name');
        const win = document.getElementById('win');
        const draw = document.getElementById('draw');
        const loss = document.getElementById('loss');
        const gf = document.getElementById('goals_for');
        const ga = document.getElementById('goals_against');
        const played = document.getElementById('played');

        function updatePreview() {
            document.getElementById('preview-team').innerText = team.value || '-';
            document.getElementById('preview-group').innerText = groupName.value || '-';
            const gd = (parseInt(gf.value) || 0) - (parseInt(ga.value) || 0);
            document.getElementById('preview-gd').innerText = gd;
            const points = (parseInt(win.value) || 0) * 3 + (parseInt(draw.value) || 0);
            document.getElementById('preview-points').innerText = points;
            const total = (parseInt(win.value) || 0) + (parseInt(draw.value) || 0) + (parseInt(loss.value) || 0);
            if (total > 0 && (!played.value || played.value == 0)) played.value = total;
        }
        [team, groupName, win, draw, loss, gf, ga].forEach(el => el && el.addEventListener('input', updatePreview));
        updatePreview();
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\worldcup_news\resources\views/klasemen/create.blade.php ENDPATH**/ ?>