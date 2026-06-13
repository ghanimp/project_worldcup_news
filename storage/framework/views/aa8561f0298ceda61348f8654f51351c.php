<!DOCTYPE html>
<html class="dark" lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?php echo e($news->title); ?> | FIFA World Cup 2026</title>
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
                        "secondary": "#d6baff", "tertiary": "#63df6f", "background": "#131313", "surface-container": "#1f1f1f",
                        "surface-container-low": "#1b1b1b", "surface-container-high": "#2a2a2a", "surface-container-highest": "#353535",
                        "on-background": "#e2e2e2", "on-surface-variant": "#cfc4c5", "outline-variant": "#4c4546", "error": "#ffb4ab"
                    },
                    borderRadius: { DEFAULT: "0.25rem", lg: "0.5rem", xl: "0.75rem", full: "9999px" },
                    spacing: { unit: "4px", "margin-desktop": "64px", "margin-mobile": "16px", "gutter": "24px", "container-max": "1440px" },
                    fontFamily: { "display-26": ["Anton"], "headline-lg": ["Anton"], "headline-md": ["Anton"], "label-bold": ["Noto Sans"], "body-lg": ["Noto Sans"], "body-md": ["Noto Sans"] },
                    fontSize: { "display-26": ["120px", { "lineHeight": "100px", "letterSpacing": "-0.04em" }], "headline-lg": ["64px", { "lineHeight": "60px" }], "headline-md": ["32px", { "lineHeight": "36px" }], "label-bold": ["14px", { "lineHeight": "20px", "fontWeight": "700" }], "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "500" }], "body-md": ["16px", { "lineHeight": "24px" }] }
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .news-gradient-overlay {
            background: linear-gradient(to top, #131313 0%, transparent 100%);
        }

        .text-justify {
            text-align: justify;
        }
    </style>
</head>

<body class="bg-background text-on-background font-body-md">
    <?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <main class="max-w-container-max mx-auto mb-20">
        <!-- Hero Section -->
        <section class="relative w-full h-[500px] md:h-[600px] overflow-hidden">
            <?php if($news->image): ?>
                <img src="<?php echo e(asset('storage/' . $news->image)); ?>" class="w-full h-full object-cover"
                    alt="<?php echo e($news->title); ?>">
            <?php else: ?>
                <div class="w-full h-full bg-surface-container-high flex items-center justify-center">
                    <span class="material-symbols-outlined text-8xl text-outline">image_not_supported</span>
                </div>
            <?php endif; ?>
            <div class="absolute inset-0 news-gradient-overlay"></div>
            <div class="absolute bottom-0 left-0 p-6 md:p-margin-desktop w-full max-w-4xl">
                <div class="flex flex-wrap gap-3 mb-4">
                    <span class="bg-tertiary text-on-tertiary font-label-bold px-3 py-1 rounded">BERITA UTAMA</span>
                </div>
                <h1 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg uppercase mb-4">
                    <?php echo e($news->title); ?></h1>
                <div class="flex flex-wrap items-center gap-6 text-on-surface-variant font-label-bold text-sm">
                    <div class="flex items-center gap-2"><span
                            class="material-symbols-outlined text-tertiary">person</span> <?php echo e($news->author); ?></div>
                    <div class="flex items-center gap-2"><span
                            class="material-symbols-outlined text-tertiary">calendar_today</span>
                        <?php echo e(\Carbon\Carbon::parse($news->published_at)->translatedFormat('d F Y')); ?></div>
                </div>
            </div>
        </section>

        <!-- Content & Sidebar Grid -->
        <section class="px-4 md:px-margin-desktop mt-12 grid grid-cols-12 gap-6 md:gap-8">
            <!-- Main Article Column -->
            <article class="col-span-12 md:col-span-8 space-y-8">
                <div
                    class="prose prose-invert max-w-none font-body-md text-on-background leading-relaxed space-y-4 text-justify">
                    <?php echo nl2br(e($news->content)); ?>

                </div>

                <!-- Tags & Social Sharing -->
                <div class="pt-8 border-t border-outline-variant flex flex-wrap justify-between items-center gap-4">
                    <div class="flex flex-wrap gap-2">
                        <span
                            class="px-3 py-1 bg-surface-container-high text-on-surface font-label-bold rounded-full text-xs">#WorldCup2026</span>
                        <span
                            class="px-3 py-1 bg-surface-container-high text-on-surface font-label-bold rounded-full text-xs">#News</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="font-label-bold text-on-surface-variant text-sm">BAGIKAN:</span>
                        <button
                            class="w-8 h-8 flex items-center justify-center bg-surface-container border border-outline rounded-full hover:bg-tertiary hover:text-on-tertiary transition">
                            <span class="material-symbols-outlined text-sm">share</span>
                        </button>
                    </div>
                </div>
            </article>

            <!-- Sidebar (Berita Lainnya) -->
            <aside class="col-span-12 md:col-span-4 space-y-8">
                <div class="space-y-5">
                    <h3
                        class="font-headline-md text-headline-md uppercase border-b-2 border-tertiary inline-block pb-1">
                        BERITA LAINNYA</h3>
                    <div class="space-y-4">
                        <?php
                            $otherNews = \App\Models\News::where('id', '!=', $news->id)->latest()->limit(3)->get();
                        ?>
                        <?php $__empty_1 = true; $__currentLoopData = $otherNews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <a href="<?php echo e(route('berita.show', $item->id)); ?>" class="group flex gap-4 cursor-pointer">
                                <div class="w-20 h-20 flex-shrink-0 bg-surface-container overflow-hidden rounded-md">
                                    <?php if($item->image): ?>
                                        <img src="<?php echo e(asset('storage/' . $item->image)); ?>"
                                            class="w-full h-full object-cover transition-transform group-hover:scale-110"
                                            alt="<?php echo e($item->title); ?>">
                                    <?php else: ?>
                                        <div
                                            class="w-full h-full bg-surface-container-highest flex items-center justify-center">
                                            <span class="material-symbols-outlined text-outline">image</span></div>
                                    <?php endif; ?>
                                </div>
                                <div class="space-y-1">
                                    <span
                                        class="text-tertiary font-label-bold text-[10px] uppercase"><?php echo e(\Carbon\Carbon::parse($item->published_at)->format('d M Y')); ?></span>
                                    <h4
                                        class="font-label-bold text-on-surface leading-tight group-hover:text-tertiary transition line-clamp-2">
                                        <?php echo e($item->title); ?></h4>
                                </div>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="text-on-surface-variant">Belum ada berita lain.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </aside>
        </section>
    </main>

    <?php echo $__env->make('layouts.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <script>
        document.querySelectorAll('button, a').forEach(el => {
            el.addEventListener('mousedown', () => el.style.transform = 'scale(0.96)');
            el.addEventListener('mouseup', () => el.style.transform = '');
            el.addEventListener('mouseleave', () => el.style.transform = '');
        });
    </script>
</body>

</html><?php /**PATH C:\laragon\www\worldcup_news\resources\views/detail.blade.php ENDPATH**/ ?>