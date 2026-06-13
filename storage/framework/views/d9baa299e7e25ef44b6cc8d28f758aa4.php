<!DOCTYPE html>
<html class="dark" lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita World Cup 2026 | FIFA World Cup 2026</title>

    
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Anton&amp;family=Noto+Sans:wght@400;500;700&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">

    <script id="tailwind-config">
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
                        "display-26": ["120px", {"lineHeight": "100px", "letterSpacing": "-0.04em", "fontWeight": "400"}],
                        "headline-lg-mobile": ["40px", {"lineHeight": "40px", "fontWeight": "400"}],
                        "headline-lg": ["64px", {"lineHeight": "60px", "fontWeight": "400"}],
                        "headline-md": ["32px", {"lineHeight": "36px", "fontWeight": "400"}],
                        "label-bold": ["14px", {"lineHeight": "20px", "fontWeight": "700"}],
                        "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "500"}],
                        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}]
                    }
                },
            },
        }
    </script>

    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>
<body class="bg-background text-on-background font-body-md selection:bg-tertiary selection:text-on-tertiary">

    <?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <main class="px-4 md:px-margin-desktop py-12 max-w-container-max mx-auto">
        <div class="mb-10">
            <h1 class="font-display-26 text-headline-lg uppercase text-primary mb-2">Berita World Cup 2026</h1>
            <div class="w-24 h-1 bg-tertiary rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php $__currentLoopData = $news; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-surface-container rounded-xl overflow-hidden border border-outline-variant transition-all hover:-translate-y-2 hover:shadow-2xl group">
                    <?php if($item->image): ?>
                        <div class="overflow-hidden h-56">
                            <img src="<?php echo e(asset('storage/' . $item->image)); ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" alt="<?php echo e($item->title); ?>">
                        </div>
                    <?php endif; ?>
                    <div class="p-6">
                        <div class="flex items-center gap-2 text-xs text-tertiary font-label-bold uppercase mb-3">
                            <span class="material-symbols-outlined text-sm">person</span>
                            <span><?php echo e($item->author); ?></span>
                        </div>
                        <h3 class="font-headline-md text-headline-md uppercase tracking-tight mb-4 line-clamp-2">
                            <?php echo e($item->title); ?>

                        </h3>
                        <a href="<?php echo e(route('berita.show', $item->id)); ?>" class="inline-flex items-center gap-2 text-tertiary font-label-bold uppercase tracking-widest hover:gap-4 transition-all">
                            Baca Selengkapnya
                            <span class="material-symbols-outlined text-sm">arrow_forward</span>
                        </a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <div class="mt-12 flex justify-center">
            <?php if($news->hasPages()): ?>
                <div class="flex gap-2">
                    
                    <?php if($news->onFirstPage()): ?>
                        <span class="px-4 py-2 bg-surface-container-high text-on-surface-variant rounded-lg opacity-50 cursor-not-allowed">← Prev</span>
                    <?php else: ?>
                        <a href="<?php echo e($news->previousPageUrl()); ?>" class="px-4 py-2 bg-surface-container-high text-on-surface hover:bg-tertiary hover:text-on-tertiary rounded-lg transition-all">← Prev</a>
                    <?php endif; ?>

                    
                    <?php $__currentLoopData = $news->links()->elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if(is_string($element)): ?>
                            <span class="px-4 py-2 bg-surface-container-high text-on-surface-variant rounded-lg"><?php echo e($element); ?></span>
                        <?php endif; ?>

                        <?php if(is_array($element)): ?>
                            <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($page == $news->currentPage()): ?>
                                    <span class="px-4 py-2 bg-tertiary text-on-tertiary rounded-lg font-bold"><?php echo e($page); ?></span>
                                <?php else: ?>
                                    <a href="<?php echo e($url); ?>" class="px-4 py-2 bg-surface-container-high text-on-surface hover:bg-tertiary hover:text-on-tertiary rounded-lg transition-all"><?php echo e($page); ?></a>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    
                    <?php if($news->hasMorePages()): ?>
                        <a href="<?php echo e($news->nextPageUrl()); ?>" class="px-4 py-2 bg-surface-container-high text-on-surface hover:bg-tertiary hover:text-on-tertiary rounded-lg transition-all">Next →</a>
                    <?php else: ?>
                        <span class="px-4 py-2 bg-surface-container-high text-on-surface-variant rounded-lg opacity-50 cursor-not-allowed">Next →</span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <?php echo $__env->make('layouts.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <script>
        // Micro-interaction
        document.querySelectorAll('button, a').forEach(el => {
            el.addEventListener('mousedown', () => { el.style.transform = 'scale(0.96)'; });
            el.addEventListener('mouseup', () => { el.style.transform = ''; });
            el.addEventListener('mouseleave', () => { el.style.transform = ''; });
        });
    </script>
</body>
</html><?php /**PATH C:\laragon\www\worldcup_news\resources\views/public/berita.blade.php ENDPATH**/ ?>