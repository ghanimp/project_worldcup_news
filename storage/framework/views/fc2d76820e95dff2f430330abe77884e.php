<!DOCTYPE html>
<html class="dark" lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Jadwal Pertandingan | FIFA World Cup 2026</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Anton&amp;family=Noto+Sans:wght@400;500;700&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">

    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "surface-container-low": "#1b1b1b",
                        "surface-container": "#1f1f1f",
                        "inverse-primary": "#5e5e5e",
                        "outline-variant": "#4c4546",
                        "tertiary-fixed": "#80fd88",
                        "on-tertiary-container": "#00882c",
                        "on-secondary-fixed-variant": "#573190",
                        "surface-variant": "#353535",
                        "on-secondary-container": "#cba9ff",
                        "inverse-surface": "#e2e2e2",
                        "tertiary-fixed-dim": "#63df6f",
                        "on-error-container": "#ffdad6",
                        "background": "#131313",
                        "on-background": "#e2e2e2",
                        "on-primary-fixed": "#1b1b1b",
                        "error": "#ffb4ab",
                        "secondary-fixed": "#ecdcff",
                        "tertiary": "#63df6f",
                        "surface-container-high": "#2a2a2a",
                        "outline": "#988e90",
                        "inverse-on-surface": "#303030",
                        "primary-fixed-dim": "#c6c6c6",
                        "on-tertiary": "#00390e",
                        "surface-tint": "#c6c6c6",
                        "surface-container-highest": "#353535",
                        "on-primary-fixed-variant": "#474747",
                        "surface": "#131313",
                        "on-tertiary-fixed": "#002105",
                        "secondary-container": "#5a3393",
                        "on-primary-container": "#757575",
                        "on-error": "#690005",
                        "primary-container": "#000000",
                        "on-surface-variant": "#cfc4c5",
                        "on-secondary-fixed": "#280057",
                        "surface-container-lowest": "#0e0e0e",
                        "primary-fixed": "#e2e2e2",
                        "surface-dim": "#131313",
                        "primary": "#c6c6c6",
                        "secondary-fixed-dim": "#d6baff",
                        "secondary": "#d6baff",
                        "on-tertiary-fixed-variant": "#005318",
                        "on-secondary": "#401579",
                        "tertiary-container": "#000000",
                        "surface-bright": "#393939",
                        "on-primary": "#303030",
                        "on-surface": "#e2e2e2",
                        "error-container": "#93000a"
                    },
                    borderRadius: {
                        DEFAULT: "0.25rem",
                        lg: "0.5rem",
                        xl: "0.75rem",
                        full: "9999px"
                    },
                    spacing: {
                        unit: "4px",
                        "margin-desktop": "64px",
                        gutter: "24px",
                        "container-max": "1440px",
                        "margin-mobile": "16px"
                    },
                    fontFamily: {
                        "display-26": ["Anton"],
                        "headline-lg-mobile": ["Anton"],
                        "headline-lg": ["Anton"],
                        "headline-md": ["Anton"],
                        "label-bold": ["Noto Sans"],
                        "body-lg": ["Noto Sans"],
                        "body-md": ["Noto Sans"]
                    },
                    fontSize: {
                        "display-26": ["120px", { "lineHeight": "100px", "letterSpacing": "-0.04em", "fontWeight": "400" }],
                        "headline-lg-mobile": ["40px", { "lineHeight": "40px", "fontWeight": "400" }],
                        "headline-lg": ["64px", { "lineHeight": "60px", "fontWeight": "400" }],
                        "headline-md": ["32px", { "lineHeight": "36px", "fontWeight": "400" }],
                        "label-bold": ["14px", { "lineHeight": "20px", "fontWeight": "700" }],
                        "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "500" }],
                        "body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }]
                    }
                },
            },
        }
    </script>

    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .hero-pattern {
            background-image: radial-gradient(circle at 2px 2px, rgba(99, 223, 111, 0.1) 1px, transparent 0);
            background-size: 24px 24px;
        }
    </style>
</head>

<body class="bg-background text-on-background selection:bg-tertiary selection:text-on-tertiary">

    <?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <main>
        <!-- Hero Section - Responsif -->
        <section
            class="relative w-full h-[250px] md:h-[400px] flex items-end bg-surface-container-lowest overflow-hidden">
            <div class="absolute inset-0 z-0">
                <img class="w-full h-full object-cover opacity-40"
                    src="https://la28.org/content/dam/latwentyeight/olympic-sports/desktop/OLYFootballDesktop.jpg"
                    alt="Stadium Match">
                <div class="absolute inset-0 bg-gradient-to-t from-background via-background/60 to-transparent"></div>
                <div class="absolute inset-0 hero-pattern opacity-30"></div>
            </div>
            <div class="relative z-10 w-full max-w-container-max mx-auto px-4 md:px-margin-desktop pb-6 md:pb-12">
                <h1 class="font-display-26 text-3xl md:text-display-26 uppercase text-on-background leading-tight">
                    Jadwal Pertandingan</h1>
            </div>
        </section>

        <!-- Filter dan Search - Responsif Full Width -->
        <div class="bg-surface-container-low border-b border-outline-variant sticky top-[72px] z-40">
            <div class="max-w-container-max mx-auto px-4 md:px-margin-desktop py-3">
                <form method="GET" action="<?php echo e(url('/jadwal')); ?>"
                    class="flex flex-col sm:flex-row flex-wrap gap-2 items-stretch sm:items-center">
                    <!-- Search Input -->
                    <div class="relative flex-1 min-w-[150px]">
                        <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                            placeholder="Cari tim atau stadion..."
                            class="w-full bg-surface-container border border-outline-variant rounded-lg px-4 py-2 pl-9 text-sm focus:ring-2 focus:ring-tertiary">
                        <span
                            class="absolute left-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-sm text-outline">search</span>
                    </div>

                    <!-- Filter Dropdown -->
                    <div class="flex-1 sm:flex-none">
                        <select name="babak" onchange="this.form.submit()"
                            class="w-full bg-surface-container border border-outline-variant rounded-lg px-4 py-2 text-sm">
                            <option value="">Semua Babak</option>
                            <option value="Fase Grup" <?php echo e(request('babak') == 'Fase Grup' ? 'selected' : ''); ?>>Fase Grup
                            </option>
                            <option value="32 Besar" <?php echo e(request('babak') == '32 Besar' ? 'selected' : ''); ?>>32 Besar
                            </option>
                            <option value="16 Besar" <?php echo e(request('babak') == '16 Besar' ? 'selected' : ''); ?>>16 Besar
                            </option>
                            <option value="Perempat Final" <?php echo e(request('babak') == 'Perempat Final' ? 'selected' : ''); ?>>
                                Perempat Final</option>
                            <option value="Semifinal" <?php echo e(request('babak') == 'Semifinal' ? 'selected' : ''); ?>>Semifinal
                            </option>
                            <option value="Perebutan Tempat Ketiga" <?php echo e(request('babak') == 'Perebutan Tempat Ketiga' ? 'selected' : ''); ?>>Perebutan Tempat Ketiga</option>
                            <option value="Final" <?php echo e(request('babak') == 'Final' ? 'selected' : ''); ?>>Final</option>
                        </select>
                    </div>

                    <button type="submit"
                        class="bg-secondary-container text-on-secondary-container px-4 py-2 rounded-lg text-sm">Filter</button>

                    <?php if(request('babak') || request('search')): ?>
                        <a href="<?php echo e(url('/jadwal')); ?>" class="text-tertiary text-sm hover:underline text-center">Reset</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Konten Jadwal - Full Width Responsif -->
        <section class="max-w-container-max mx-auto px-4 md:px-margin-desktop py-8 md:py-16">
            <div class="space-y-10 md:space-y-12">
                <?php
                    $grouped = $pertandingan->groupBy(function ($item) {
                        return \Carbon\Carbon::parse($item->match_date)->format('d F Y');
                    });
                ?>
                <?php $__empty_1 = true; $__currentLoopData = $grouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date => $matches): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div>
                        <div class="flex items-center gap-4 mb-4 md:mb-6">
                            <h2 class="font-headline-md text-xl md:text-headline-md uppercase text-secondary"><?php echo e($date); ?>

                            </h2>
                            <div class="h-[2px] flex-grow bg-secondary/20"></div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-6">
                            <?php $__currentLoopData = $matches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $match): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php
                                                        if (strlen($match->group_name) == 1) {
                                                            $badgeText = 'Grup ' . $match->group_name;
                                                            $badgeColor = 'text-tertiary';
                                                            $borderColor = 'border-tertiary';
                                                        } elseif ($match->group_name == '32 Besar') {
                                                            $badgeText = '32 Besar';
                                                            $badgeColor = 'text-secondary';
                                                            $borderColor = 'border-secondary';
                                                        } elseif ($match->group_name == '16 Besar') {
                                                            $badgeText = '16 Besar';
                                                            $badgeColor = 'text-blue-400';
                                                            $borderColor = 'border-blue-500';
                                                        } elseif ($match->group_name == 'Perempat Final') {
                                                            $badgeText = 'Perempat Final';
                                                            $badgeColor = 'text-amber-400';
                                                            $borderColor = 'border-amber-500';
                                                        } elseif ($match->group_name == 'Semifinal') {
                                                            $badgeText = 'Semifinal';
                                                            $badgeColor = 'text-purple-400';
                                                            $borderColor = 'border-purple-500';
                                                        } elseif ($match->group_name == 'Final') {
                                                            $badgeText = 'Final';
                                                            $badgeColor = 'text-yellow-400';
                                                            $borderColor = 'border-yellow-500';
                                                        } else {
                                                            $badgeText = $match->group_name;
                                                            $badgeColor = 'text-outline';
                                                            $borderColor = 'border-outline';
                                                        }
                                                    ?>
                                <div
                                                        class="group bg-surface-container p-4 md:p-6 border-l-4 <?php echo e($borderColor); ?> border border-outline-variant hover:border-tertiary transition-all duration-300 rounded-r-xl">
                                                        <div class="flex justify-between items-start mb-3 md:mb-4">
                                                            <span
                                                                class="<?php echo e($badgeColor); ?> font-label-bold uppercase tracking-tighter text-xs"><?php echo e($badgeText); ?></span>
                                                            <div class="text-right">
                                                                <div class="font-headline-md text-xl md:text-headline-md text-on-surface">
                                                                    <?php echo e(\Carbon\Carbon::parse($match->match_time)->format('H:i')); ?></div>
                                                                <div
                                                                    class="text-on-surface-variant text-[10px] md:text-xs uppercase font-label-bold">
                                                                    WIB</div>
                                                            </div>
                                                        </div>
                                                        <h3
                                                            class="font-headline-md text-base md:text-headline-md text-on-surface mb-3 leading-tight">
                                                            <?php echo e($match->team_a); ?> <span class="text-tertiary text-lg md:text-2xl">VS</span>
                                                            <?php echo e($match->team_b); ?>

                                                        </h3>
                                                        <div
                                                            class="flex items-center gap-2 text-on-surface-variant border-t border-outline-variant/30 pt-3 md:pt-4">
                                                            <span class="material-symbols-outlined text-sm">stadium</span>
                                                            <span
                                                                class="text-xs md:text-sm font-label-bold uppercase truncate"><?php echo e($match->stadium); ?></span>
                                                        </div>
                                                    </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center py-16 bg-surface-container-low rounded-xl">
                        <span class="material-symbols-outlined text-6xl text-outline mb-3">sports_soccer</span>
                        <p class="text-on-surface-variant">Tidak ada pertandingan untuk babak yang dipilih.</p>
                        <a href="<?php echo e(url('/jadwal')); ?>" class="inline-block mt-4 text-tertiary hover:underline">Lihat semua
                            pertandingan</a>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <?php echo $__env->make('layouts.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <script>
        document.querySelectorAll('button, a').forEach(el => {
            el.addEventListener('mousedown', () => { el.style.transform = 'scale(0.96)'; });
            el.addEventListener('mouseup', () => { el.style.transform = ''; });
            el.addEventListener('mouseleave', () => { el.style.transform = ''; });
        });
    </script>
</body>

</html><?php /**PATH C:\laragon\www\worldcup_news\resources\views/public/jadwal.blade.php ENDPATH**/ ?>