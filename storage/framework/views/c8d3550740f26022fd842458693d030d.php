<?php $__env->startSection('header_title'); ?>
    <h2 class="font-headline-md text-headline-md text-primary uppercase">Dashboard Admin</h2>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header_desc'); ?>
    <p class="font-body-md text-body-md text-outline">Overview statistik dan data turnamen World Cup 2026.</p>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <!-- Statistik Grid (stack di HP) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 md:gap-gutter mb-8 md:mb-12">
        <!-- Berita -->
        <div
            class="bg-surface-container p-5 md:p-8 vibrant-border-blue hover:bg-surface-container-high transition-all group rounded-lg">
            <div class="flex justify-between items-start mb-3 md:mb-4">
                <span
                    class="material-symbols-outlined text-outline group-hover:text-blue-400 transition-colors text-2xl md:text-3xl">newspaper</span>
                <span class="text-[10px] md:text-xs font-label-bold text-outline uppercase">Total</span>
            </div>
            <div class="font-headline-lg text-3xl md:text-headline-lg text-on-surface"><?php echo e($totalNews ?? 0); ?></div>
            <div class="font-label-bold text-[11px] md:text-label-bold text-outline uppercase tracking-widest mt-1">Berita
            </div>
        </div>

        <!-- Pertandingan -->
        <div
            class="bg-surface-container p-5 md:p-8 vibrant-border-yellow hover:bg-surface-container-high transition-all group rounded-lg">
            <div class="flex justify-between items-start mb-3 md:mb-4">
                <span
                    class="material-symbols-outlined text-outline group-hover:text-yellow-400 transition-colors text-2xl md:text-3xl">sports_soccer</span>
                <span class="text-[10px] md:text-xs font-label-bold text-outline uppercase">Total</span>
            </div>
            <div class="font-headline-lg text-3xl md:text-headline-lg text-on-surface"><?php echo e($totalMatches ?? 0); ?></div>
            <div class="font-label-bold text-[11px] md:text-label-bold text-outline uppercase tracking-widest mt-1">
                Pertandingan</div>
        </div>

        <!-- Klasemen -->
        <div
            class="bg-surface-container p-5 md:p-8 vibrant-border-red hover:bg-surface-container-high transition-all group rounded-lg">
            <div class="flex justify-between items-start mb-3 md:mb-4">
                <span
                    class="material-symbols-outlined text-outline group-hover:text-red-400 transition-colors text-2xl md:text-3xl">leaderboard</span>
                <span class="text-[10px] md:text-xs font-label-bold text-outline uppercase">Total</span>
            </div>
            <div class="font-headline-lg text-3xl md:text-headline-lg text-on-surface"><?php echo e($totalKlasemen ?? 0); ?></div>
            <div class="font-label-bold text-[11px] md:text-label-bold text-outline uppercase tracking-widest mt-1">Klasemen
            </div>
        </div>
    </div>

    <div class="w-full h-px bg-outline-variant opacity-20 my-6 md:my-8"></div>

    <!-- Quick Actions (stack di HP) -->
    <div class="space-y-5 md:space-y-6">
        <h4 class="font-label-bold text-label-bold text-outline uppercase tracking-[0.2em] text-xs md:text-sm">Quick Actions
        </h4>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 md:gap-gutter">
            <!-- Kelola Berita -->
            <a href="/news"
                class="group relative flex flex-col items-center justify-center py-6 md:py-10 bg-blue-600 hover:bg-blue-500 text-white transition-all overflow-hidden active:scale-95 rounded-xl no-underline">
                <div
                    class="absolute inset-0 bg-white/5 opacity-0 group-hover:opacity-100 transition-opacity amplify-pattern">
                </div>
                <span class="material-symbols-outlined text-3xl md:text-4xl mb-2 md:mb-4"
                    style="font-variation-settings: 'FILL' 1;">add_circle</span>
                <span class="font-headline-md text-base md:text-lg uppercase tracking-wider">Kelola Berita</span>
            </a>
            <!-- Kelola Jadwal -->
            <a href="/pertandingan"
                class="group relative flex flex-col items-center justify-center py-6 md:py-10 bg-amber-500 hover:bg-amber-400 text-black transition-all overflow-hidden active:scale-95 rounded-xl no-underline">
                <div
                    class="absolute inset-0 bg-black/5 opacity-0 group-hover:opacity-100 transition-opacity amplify-pattern">
                </div>
                <span class="material-symbols-outlined text-3xl md:text-4xl mb-2 md:mb-4"
                    style="font-variation-settings: 'FILL' 1;">event_note</span>
                <span class="font-headline-md text-base md:text-lg uppercase tracking-wider">Kelola Jadwal</span>
            </a>
            <!-- Kelola Klasemen -->
            <a href="/klasemen"
                class="group relative flex flex-col items-center justify-center py-6 md:py-10 bg-rose-600 hover:bg-rose-500 text-white transition-all overflow-hidden active:scale-95 rounded-xl no-underline">
                <div
                    class="absolute inset-0 bg-white/5 opacity-0 group-hover:opacity-100 transition-opacity amplify-pattern">
                </div>
                <span class="material-symbols-outlined text-3xl md:text-4xl mb-2 md:mb-4"
                    style="font-variation-settings: 'FILL' 1;">grade</span>
                <span class="font-headline-md text-base md:text-lg uppercase tracking-wider">Kelola Klasemen</span>
            </a>
        </div>
    </div>

    <!-- Berita Terbaru (Responsif) -->
    <?php if(isset($recentNews) && $recentNews->count()): ?>
        <div class="flex flex-col lg:grid lg:grid-cols-12 gap-6 md:gap-gutter mt-10 md:mt-12">
            <!-- Kolom Kiri: Daftar Berita -->
            <div class="w-full lg:col-span-8 bg-surface-container-low p-5 md:p-10 border border-outline-variant/30 rounded-xl">
                <div class="flex flex-wrap justify-between items-center gap-3 mb-6 md:mb-8">
                    <h4 class="font-headline-md text-xl md:text-2xl text-on-surface uppercase">Berita Terbaru</h4>
                    <a href="/news" class="text-tertiary font-label-bold uppercase text-[11px] md:text-xs hover:underline">View
                        All</a>
                </div>
                <div class="space-y-5 md:space-y-6">
                    <?php $__currentLoopData = $recentNews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $newsItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div
                            class="flex flex-col sm:flex-row gap-3 sm:gap-6 p-3 sm:p-4 hover:bg-surface-container transition-colors group cursor-pointer rounded-lg">
                            <div class="w-full sm:w-24 h-48 sm:h-24 bg-surface-container-high shrink-0 rounded-md overflow-hidden">
                                <?php if($newsItem->image): ?>
                                    <img src="<?php echo e(asset('storage/' . $newsItem->image)); ?>"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform"
                                        alt="<?php echo e($newsItem->title); ?>">
                                <?php else: ?>
                                    <div class="w-full h-full bg-tertiary-container flex items-center justify-center">
                                        <span class="material-symbols-outlined text-tertiary">image</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="flex-1">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="text-xs font-label-bold text-secondary uppercase tracking-widest">Berita</span>
                                    <span
                                        class="text-[10px] text-outline font-label-bold"><?php echo e($newsItem->created_at->diffForHumans()); ?></span>
                                </div>
                                <h5
                                    class="font-label-bold text-base md:text-lg text-on-surface group-hover:text-secondary transition-colors line-clamp-2 mt-1">
                                    <?php echo e($newsItem->title); ?></h5>
                                <p class="text-xs md:text-sm text-outline mt-1 line-clamp-2">
                                    <?php echo e(Str::limit(strip_tags($newsItem->content ?? ''), 80)); ?></p>
                            </div>
                        </div>
                        <?php if(!$loop->last): ?>
                            <div class="h-px bg-outline-variant opacity-10"></div>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <!-- Kolom Kanan: Server Statistics -->
            <div class="w-full lg:col-span-4">
                <div
                    class="bg-surface-container-low p-5 md:p-8 border border-outline-variant/30 rounded-xl h-full flex flex-col">
                    <h4 class="font-headline-md text-lg md:text-xl text-on-surface uppercase mb-4 md:mb-6">Server Statistics
                    </h4>
                    <div class="space-y-6 md:space-y-8 flex-1">
                        <div>
                            <div
                                class="flex justify-between text-[10px] md:text-xs font-label-bold uppercase text-outline mb-2">
                                <span>Server Load</span>
                                <span class="text-on-surface">32%</span>
                            </div>
                            <div class="h-1 bg-surface-container-highest w-full overflow-hidden rounded-full">
                                <div class="h-full bg-tertiary w-[32%] rounded-full"></div>
                            </div>
                        </div>
                        <div>
                            <div
                                class="flex justify-between text-[10px] md:text-xs font-label-bold uppercase text-outline mb-2">
                                <span>Cache Efficiency</span>
                                <span class="text-on-surface">98.4%</span>
                            </div>
                            <div class="h-1 bg-surface-container-highest w-full overflow-hidden rounded-full">
                                <div class="h-full bg-secondary w-[98.4%] rounded-full"></div>
                            </div>
                        </div>
                        <div>
                            <div
                                class="flex justify-between text-[10px] md:text-xs font-label-bold uppercase text-outline mb-2">
                                <span>User Concurrent</span>
                                <span class="text-on-surface">12,402</span>
                            </div>
                            <div class="h-1 bg-surface-container-highest w-full overflow-hidden rounded-full">
                                <div class="h-full bg-blue-500 w-[65%] rounded-full"></div>
                            </div>
                        </div>
                    </div>
                    <button
                        class="mt-6 md:mt-8 py-2.5 md:py-3 w-full border border-outline-variant text-[10px] md:text-xs font-label-bold uppercase hover:bg-surface-container-highest transition-colors rounded-lg">
                        Diagnostics Detail
                    </button>
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\worldcup_news\resources\views/dashboard.blade.php ENDPATH**/ ?>