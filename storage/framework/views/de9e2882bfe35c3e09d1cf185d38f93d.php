

<?php $__env->startSection('header_title'); ?>
    <h2 class="font-headline-md text-headline-md text-primary uppercase">Kelola Klasemen</h2>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header_desc'); ?>
    <p class="font-body-md text-body-md text-outline">Update klasemen per grup, statistik tim, dan poin.</p>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6 md:space-y-8">
        <!-- Tombol Tambah & Form Filter + Search (stack di HP) -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <a href="<?php echo e(route('klasemen.create')); ?>"
                class="bg-tertiary text-on-tertiary px-5 py-2.5 md:px-6 md:py-3 font-label-bold uppercase tracking-widest flex items-center gap-2 active:scale-95 transition-transform rounded-lg w-fit text-sm md:text-base">
                <span class="material-symbols-outlined text-base md:text-xl">add</span>
                Tambah Tim
            </a>

            <form method="GET" action="<?php echo e(route('klasemen.index')); ?>" class="flex flex-wrap items-center gap-2">
                <!-- Filter Grup -->
                <select name="group"
                    class="flex-1 min-w-[120px] bg-surface-container border border-outline-variant rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-tertiary">
                    <option value="">Semua Grup</option>
                    <option value="A" <?php echo e(request('group') == 'A' ? 'selected' : ''); ?>>Grup A</option>
                    <option value="B" <?php echo e(request('group') == 'B' ? 'selected' : ''); ?>>Grup B</option>
                    <option value="C" <?php echo e(request('group') == 'C' ? 'selected' : ''); ?>>Grup C</option>
                    <option value="D" <?php echo e(request('group') == 'D' ? 'selected' : ''); ?>>Grup D</option>
                    <option value="E" <?php echo e(request('group') == 'E' ? 'selected' : ''); ?>>Grup E</option>
                    <option value="F" <?php echo e(request('group') == 'F' ? 'selected' : ''); ?>>Grup F</option>
                    <option value="G" <?php echo e(request('group') == 'G' ? 'selected' : ''); ?>>Grup G</option>
                    <option value="H" <?php echo e(request('group') == 'H' ? 'selected' : ''); ?>>Grup H</option>
                    <option value="I" <?php echo e(request('group') == 'I' ? 'selected' : ''); ?>>Grup I</option>
                    <option value="J" <?php echo e(request('group') == 'J' ? 'selected' : ''); ?>>Grup J</option>
                    <option value="K" <?php echo e(request('group') == 'K' ? 'selected' : ''); ?>>Grup K</option>
                    <option value="L" <?php echo e(request('group') == 'L' ? 'selected' : ''); ?>>Grup L</option>
                </select>

                <!-- Input Pencarian -->
                <div class="relative flex-1 min-w-[160px]">
                    <input type="text" name="search" value="<?php echo e($search ?? ''); ?>" placeholder="Cari tim..."
                        class="w-full bg-surface-container border border-outline-variant rounded-lg px-3 py-2 pl-8 text-sm focus:ring-2 focus:ring-tertiary">
                    <span
                        class="absolute left-2 top-1/2 -translate-y-1/2 material-symbols-outlined text-sm text-outline">search</span>
                </div>

                <button type="submit"
                    class="bg-secondary-container text-on-secondary-container px-3 py-2 rounded-lg text-sm hover:bg-secondary/20 transition-all">Filter</button>

                <?php if(request('group') || request('search')): ?>
                    <a href="<?php echo e(route('klasemen.index')); ?>"
                        class="border border-outline-variant text-on-surface-variant px-3 py-2 rounded-lg text-sm hover:bg-surface-container-high transition-all">Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Indikator filter aktif -->
        <?php if(request('group') || request('search')): ?>
            <div class="text-xs md:text-sm text-outline px-1">
                <?php if(request('group')): ?> Grup: <strong class="text-tertiary"><?php echo e(request('group')); ?></strong> <?php endif; ?>
                <?php if(request('search')): ?> <?php if(request('group')): ?> &nbsp;|&nbsp; <?php endif; ?> Pencarian: <strong
                class="text-tertiary"><?php echo e(request('search')); ?></strong> <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Daftar Klasemen Per Grup -->
        <?php $__empty_1 = true; $__currentLoopData = $klasemen->groupBy('group_name'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group => $teams): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="bg-surface-container rounded-xl overflow-hidden border border-outline-variant">
                <div class="bg-secondary-container px-4 md:px-6 py-3 md:py-4">
                    <h2
                        class="font-headline-md text-lg md:text-headline-md text-on-secondary-container uppercase tracking-tight">
                        Grup <?php echo e($group); ?></h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[700px] md:min-w-[800px] text-left">
                        <thead
                            class="bg-surface-container-high text-on-surface-variant font-label-bold uppercase text-[10px] md:text-xs tracking-wider border-b border-outline-variant">
                            <tr>
                                <th class="px-3 md:px-4 py-2 md:py-3 text-center w-10 md:w-12">#</th>
                                <th class="px-3 md:px-4 py-2 md:py-3">TIM</th>
                                <th class="px-2 md:px-4 py-2 md:py-3 text-center w-10 md:w-12">T</th>
                                <th class="px-2 md:px-4 py-2 md:py-3 text-center w-10 md:w-12">M</th>
                                <th class="px-2 md:px-4 py-2 md:py-3 text-center w-10 md:w-12">S</th>
                                <th class="px-2 md:px-4 py-2 md:py-3 text-center w-10 md:w-12">K</th>
                                <th class="px-2 md:px-4 py-2 md:py-3 text-center w-10 md:w-12">GM</th>
                                <th class="px-2 md:px-4 py-2 md:py-3 text-center w-10 md:w-12">GK</th>
                                <th class="px-2 md:px-4 py-2 md:py-3 text-center w-10 md:w-12">SG</th>
                                <th class="px-2 md:px-4 py-2 md:py-3 text-center w-12 md:w-16">POIN</th>
                                <th class="px-2 md:px-4 py-2 md:py-3 text-center w-20 md:w-24">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            <?php $__currentLoopData = $teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $rowClass = '';
                                    if ($index == 0 || $index == 1) {
                                        $rowClass = 'bg-blue-900/30';
                                    } elseif ($index == 2) {
                                        $rowClass = 'bg-orange-900/30';
                                    }
                                ?>
                                <tr class="<?php echo e($rowClass); ?> hover:bg-surface-container-high transition-colors">
                                    <td class="px-3 md:px-4 py-2 md:py-3 text-center font-label-bold text-sm"><?php echo e($index + 1); ?></td>
                                    <td
                                        class="px-3 md:px-4 py-2 md:py-3 font-label-bold uppercase tracking-wide text-sm md:text-base">
                                        <?php echo e($item->team); ?></td>
                                    <td class="px-2 md:px-4 py-2 md:py-3 text-center text-sm"><?php echo e($item->played); ?></td>
                                    <td class="px-2 md:px-4 py-2 md:py-3 text-center text-sm"><?php echo e($item->win); ?></td>
                                    <td class="px-2 md:px-4 py-2 md:py-3 text-center text-sm"><?php echo e($item->draw); ?></td>
                                    <td class="px-2 md:px-4 py-2 md:py-3 text-center text-sm"><?php echo e($item->loss); ?></td>
                                    <td class="px-2 md:px-4 py-2 md:py-3 text-center text-sm"><?php echo e($item->goals_for); ?></td>
                                    <td class="px-2 md:px-4 py-2 md:py-3 text-center text-sm"><?php echo e($item->goals_against); ?></td>
                                    <td
                                        class="px-2 md:px-4 py-2 md:py-3 text-center text-sm <?php echo e($item->goal_difference >= 0 ? 'text-tertiary' : 'text-error'); ?>">
                                        <?php echo e($item->goal_difference); ?></td>
                                    <td class="px-2 md:px-4 py-2 md:py-3 text-center">
                                        <span
                                            class="bg-tertiary text-on-tertiary font-label-bold px-1.5 py-0.5 md:px-2 md:py-1 rounded-full text-xs md:text-sm"><?php echo e($item->points); ?></span>
                                    </td>
                                    <td class="px-2 md:px-4 py-2 md:py-3 text-center">
                                        <div class="flex items-center justify-center gap-1 md:gap-2">
                                            <a href="<?php echo e(route('klasemen.edit', $item->id)); ?>"
                                                class="inline-flex items-center justify-center bg-surface-container-highest p-1.5 md:p-2 rounded-lg hover:bg-amber-500/40 transition-colors">
                                                <span
                                                    class="material-symbols-outlined text-sm md:text-base text-amber-400">edit</span>
                                            </a>
                                            <form action="<?php echo e(route('klasemen.destroy', $item->id)); ?>" method="POST"
                                                onsubmit="return confirm('Yakin hapus data klasemen ini?')">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit"
                                                    class="inline-flex items-center justify-center bg-surface-container-highest p-1.5 md:p-2 rounded-lg hover:bg-red-500/40 transition-colors">
                                                    <span
                                                        class="material-symbols-outlined text-sm md:text-base text-red-400">delete</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="text-center py-16 bg-surface-container-low rounded-xl">
                <span class="material-symbols-outlined text-6xl text-outline mb-3">leaderboard</span>
                <p class="text-on-surface-variant">Belum ada data klasemen. Silakan tambah tim.</p>
                <a href="<?php echo e(route('klasemen.create')); ?>" class="inline-block mt-4 text-tertiary hover:underline">+ Tambah
                    Tim</a>
            </div>
        <?php endif; ?>

        <!-- Pagination (jika menggunakan paginate) -->
        <?php if(method_exists($klasemen, 'hasPages') && $klasemen->hasPages()): ?>
            <div class="mt-6 overflow-x-auto pb-2">
                <?php echo e($klasemen->links()); ?>

            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
    <style>
        .pagination {
            display: flex;
            justify-content: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .pagination .page-item .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            padding: 0 6px;
            background-color: #2a2a2a;
            color: #e2e2e2;
            border-radius: 8px;
            transition: all 0.2s;
            font-size: 13px;
        }

        @media (min-width: 768px) {
            .pagination .page-item .page-link {
                min-width: 40px;
                height: 40px;
                padding: 0 8px;
                font-size: 14px;
            }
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
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\worldcup_news\resources\views/klasemen/index.blade.php ENDPATH**/ ?>