

<?php $__env->startSection('header_title'); ?>
    <h2 class="font-headline-md text-headline-md text-primary uppercase">Kelola Pertandingan</h2>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header_desc'); ?>
    <p class="font-body-md text-body-md text-outline">Atur jadwal pertandingan, grup, stadion, dan waktu.</p>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-8">
    <!-- Tombol Tambah & Form Filter + Search -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <a href="<?php echo e(route('pertandingan.create')); ?>" class="bg-tertiary text-on-tertiary px-6 py-3 font-label-bold uppercase tracking-widest flex items-center gap-2 active:scale-95 transition-transform rounded-lg w-fit">
            <span class="material-symbols-outlined">add</span>
            Tambah Pertandingan
        </a>

        <form method="GET" action="<?php echo e(route('pertandingan.index')); ?>" class="flex flex-wrap items-center gap-2">
            <!-- Filter Babak -->
            <select name="babak" class="bg-surface-container border border-outline-variant rounded-lg px-4 py-2 text-sm">
                <option value="">Semua Babak</option>
                <option value="Fase Grup" <?php echo e(request('babak') == 'Fase Grup' ? 'selected' : ''); ?>>Fase Grup</option>
                <option value="32 Besar" <?php echo e(request('babak') == '32 Besar' ? 'selected' : ''); ?>>32 Besar</option>
                <option value="16 Besar" <?php echo e(request('babak') == '16 Besar' ? 'selected' : ''); ?>>16 Besar</option>
                <option value="Perempat Final" <?php echo e(request('babak') == 'Perempat Final' ? 'selected' : ''); ?>>Perempat Final</option>
                <option value="Semifinal" <?php echo e(request('babak') == 'Semifinal' ? 'selected' : ''); ?>>Semifinal</option>
                <option value="Perebutan Tempat Ketiga" <?php echo e(request('babak') == 'Perebutan Tempat Ketiga' ? 'selected' : ''); ?>>Perebutan Tempat Ketiga</option>
                <option value="Final" <?php echo e(request('babak') == 'Final' ? 'selected' : ''); ?>>Final</option>
            </select>

            <!-- Input Pencarian -->
            <div class="relative">
                <input type="text" name="search" value="<?php echo e($search ?? ''); ?>" placeholder="Cari tim, grup, stadion..." 
                    class="w-64 bg-surface-container border border-outline-variant rounded-lg px-4 py-2 pl-9 text-sm focus:ring-2 focus:ring-tertiary">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-sm text-outline">search</span>
            </div>

            <button type="submit" class="bg-secondary-container text-on-secondary-container px-4 py-2 rounded-lg text-sm">Filter</button>

            <?php if(request('babak') || request('search')): ?>
                <a href="<?php echo e(route('pertandingan.index')); ?>" class="border border-outline-variant text-on-surface-variant px-4 py-2 rounded-lg text-sm hover:bg-surface-container-high">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Indikator filter aktif -->
    <?php if(request('babak') || request('search')): ?>
        <div class="text-sm text-outline">
            <?php if(request('babak')): ?> Babak: <strong class="text-tertiary"><?php echo e(request('babak')); ?></strong> <?php endif; ?>
            <?php if(request('search')): ?> <?php if(request('babak')): ?> &nbsp;|&nbsp; <?php endif; ?> Pencarian: <strong class="text-tertiary"><?php echo e(request('search')); ?></strong> <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Grid Card Pertandingan -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <?php $__empty_1 = true; $__currentLoopData = $pertandingan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $match): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                // Tentukan warna badge berdasarkan babak
                if (strlen($match->group_name) == 1) {
                    $badgeColor = 'bg-tertiary text-on-tertiary';
                    $badgeText = 'Fase Grup ' . $match->group_name;
                } elseif ($match->group_name == '32 Besar') {
                    $badgeColor = 'bg-secondary text-on-secondary';
                    $badgeText = '32 Besar';
                } elseif ($match->group_name == '16 Besar') {
                    $badgeColor = 'bg-blue-600 text-white';
                    $badgeText = '16 Besar';
                } elseif ($match->group_name == 'Perempat Final') {
                    $badgeColor = 'bg-amber-600 text-white';
                    $badgeText = 'Perempat Final';
                } elseif ($match->group_name == 'Semifinal') {
                    $badgeColor = 'bg-purple-600 text-white';
                    $badgeText = 'Semifinal';
                } elseif ($match->group_name == 'Perebutan Tempat Ketiga') {
                    $badgeColor = 'bg-cyan-600 text-white';
                    $badgeText = 'Perebutan Tempat Ketiga';
                } elseif ($match->group_name == 'Final') {
                    $badgeColor = 'bg-yellow-600 text-black';
                    $badgeText = 'Final';
                } else {
                    $badgeColor = 'bg-surface-container-highest text-on-surface-variant';
                    $badgeText = $match->group_name;
                }
            ?>
            <div class="bg-surface-container-low border border-outline-variant rounded-xl overflow-hidden transition-all hover:shadow-xl hover:-translate-y-1 duration-300">
                <div class="p-5">
                    <div class="flex justify-between items-start mb-3">
                        <span class="<?php echo e($badgeColor); ?> font-label-bold px-3 py-1 text-xs uppercase tracking-widest rounded-full"><?php echo e($badgeText); ?></span>
                        <div class="flex gap-2">
                            <a href="<?php echo e(route('pertandingan.edit', $match->id)); ?>" class="inline-flex items-center justify-center bg-surface-container-highest p-2 rounded-lg hover:bg-amber-500/40 transition-colors">
                                <span class="material-symbols-outlined text-sm text-amber-400">edit</span>
                            </a>
                            <form action="<?php echo e(route('pertandingan.destroy', $match->id)); ?>" method="POST" onsubmit="return confirm('Yakin hapus pertandingan ini?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="inline-flex items-center justify-center bg-surface-container-highest p-2 rounded-lg hover:bg-red-500/40 transition-colors">
                                    <span class="material-symbols-outlined text-sm text-red-400">delete</span>
                                </button>
                            </form>
                        </div>
                    </div>
                    <h3 class="font-headline-md text-headline-md text-on-surface mb-3 leading-tight">
                        <?php echo e($match->team_a); ?> <span class="text-tertiary text-xl">VS</span> <?php echo e($match->team_b); ?>

                    </h3>
                    <div class="space-y-2 text-on-surface-variant">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-tertiary text-sm">stadium</span>
                            <span class="text-sm"><?php echo e($match->stadium); ?></span>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <div class="flex items-center gap-1">
                                <span class="material-symbols-outlined text-tertiary text-sm">event</span>
                                <span class="text-sm"><?php echo e(\Carbon\Carbon::parse($match->match_date)->format('d M Y')); ?></span>
                            </div>
                            <div class="flex items-center gap-1">
                                <span class="material-symbols-outlined text-tertiary text-sm">schedule</span>
                                <span class="text-sm"><?php echo e(\Carbon\Carbon::parse($match->match_time)->format('H:i')); ?> WIB</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-span-full text-center py-16 bg-surface-container-low rounded-xl">
                <span class="material-symbols-outlined text-6xl text-outline mb-3">sports_soccer</span>
                <p class="text-on-surface-variant">Tidak ada pertandingan ditemukan.</p>
                <a href="<?php echo e(route('pertandingan.create')); ?>" class="inline-block mt-4 text-tertiary hover:underline">+ Tambah Pertandingan</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if(method_exists($pertandingan, 'hasPages') && $pertandingan->hasPages()): ?>
        <div class="mt-8">
            <?php echo e($pertandingan->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .pagination {
        display: flex;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .pagination .page-item .page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 40px;
        height: 40px;
        padding: 0 8px;
        background-color: #2a2a2a;
        color: #e2e2e2;
        border-radius: 8px;
        transition: all 0.2s;
    }
    .pagination .page-item.active .page-link {
        background-color: #63df6f;
        color: #00390e;
        font-weight: bold;
    }
    .pagination .page-item.disabled .page-link {
        opacity: 0.5;
        cursor: not-allowed;
    }
    .pagination .page-item:not(.disabled):not(.active) .page-link:hover {
        background-color: #5a3393;
        color: white;
    }
</style>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\worldcup_news\resources\views/pertandingan/index.blade.php ENDPATH**/ ?>