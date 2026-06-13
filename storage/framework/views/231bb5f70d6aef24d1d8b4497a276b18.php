<!DOCTYPE html>
<html class="dark" lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WorldCup Admin Panel</title>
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
                        "secondary-container": "#5a3393",
                        "on-tertiary": "#00390e",
                        "on-secondary-fixed": "#280057",
                        "inverse-surface": "#e2e2e2",
                        "surface-variant": "#353535",
                        "surface-bright": "#393939",
                        "on-primary": "#303030",
                        "inverse-on-surface": "#303030",
                        "secondary-fixed": "#ecdcff",
                        "primary-fixed": "#e2e2e2",
                        "secondary": "#d6baff",
                        "on-surface": "#e2e2e2",
                        "surface-container-highest": "#353535",
                        "outline-variant": "#4c4546",
                        "on-tertiary-fixed": "#002105",
                        "on-surface-variant": "#cfc4c5",
                        "background": "#131313",
                        "primary-container": "#000000",
                        "on-primary-fixed-variant": "#474747",
                        "on-error-container": "#ffdad6",
                        "secondary-fixed-dim": "#d6baff",
                        "on-background": "#e2e2e2",
                        "surface-container-low": "#1b1b1b",
                        "outline": "#988e90",
                        "on-error": "#690005",
                        "tertiary-fixed-dim": "#63df6f",
                        "on-tertiary-fixed-variant": "#005318",
                        "surface-container-high": "#2a2a2a",
                        "on-primary-container": "#757575",
                        "tertiary-fixed": "#80fd88",
                        "on-secondary-fixed-variant": "#573190",
                        "on-primary-fixed": "#1b1b1b",
                        "surface-container": "#1f1f1f",
                        "error": "#ffb4ab",
                        "tertiary-container": "#000000",
                        "on-secondary": "#401579",
                        "inverse-primary": "#5e5e5e",
                        "surface-tint": "#c6c6c6",
                        "primary": "#c6c6c6",
                        "surface-dim": "#131313",
                        "primary-fixed-dim": "#c6c6c6",
                        "on-secondary-container": "#cba9ff",
                        "error-container": "#93000a",
                        "on-tertiary-container": "#00882c",
                        "tertiary": "#63df6f",
                        "surface-container-lowest": "#0e0e0e",
                        "surface": "#131313"
                    },
                    borderRadius: {
                        DEFAULT: "0.25rem",
                        lg: "0.5rem",
                        xl: "0.75rem",
                        full: "9999px"
                    },
                    spacing: {
                        gutter: "24px",
                        unit: "4px",
                        "margin-mobile": "16px",
                        "margin-desktop": "64px",
                        "container-max": "1440px"
                    },
                    fontFamily: {
                        "label-bold": ["Noto Sans"],
                        "headline-lg": ["Anton"],
                        "body-lg": ["Noto Sans"],
                        "display-26": ["Anton"],
                        "body-md": ["Noto Sans"],
                        "headline-md": ["Anton"]
                    },
                    fontSize: {
                        "label-bold": ["14px", { "lineHeight": "20px", "fontWeight": "700" }],
                        "headline-lg": ["64px", { "lineHeight": "60px", "fontWeight": "400" }],
                        "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "500" }],
                        "display-26": ["120px", { "lineHeight": "100px", "letterSpacing": "-0.04em", "fontWeight": "400" }],
                        "body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "headline-md": ["32px", { "lineHeight": "36px", "fontWeight": "400" }]
                    }
                },
            },
        }
    </script>
    <style>
        body {
            font-family: 'Noto Sans', sans-serif;
            background-color: #000000;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #1f1f1f;
        }

        ::-webkit-scrollbar-thumb {
            background: #5a3393;
            border-radius: 4px;
        }
    </style>
</head>

<body class="text-on-background min-h-screen bg-black overflow-x-hidden">
    <!-- Mobile menu overlay -->
    <div id="mobile-sidebar-overlay" class="fixed inset-0 bg-black/80 z-40 hidden transition-all"></div>
    <!-- SIDEBAR (fixed, bisa di-toggle di mobile) -->
    <aside id="sidebar"
        class="fixed top-0 left-0 w-72 bg-black flex flex-col h-full shrink-0 z-50 border-r border-outline-variant transition-transform duration-300 -translate-x-full md:translate-x-0">
        <div class="px-8 py-10">
            <h1 class="font-display-26 text-headline-md text-primary uppercase tracking-tighter leading-tight">
                WorldCup<br /><span class="text-secondary">Admin</span>
            </h1>
        </div>
        <nav class="flex-1 px-4 space-y-2 mt-8">
            <a href="/dashboard"
                class="flex items-center gap-4 px-4 py-4 <?php echo e(request()->is('dashboard') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container-highest'); ?> transition-all duration-200 rounded-lg group">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">dashboard</span>
                <span class="font-label-bold text-label-bold uppercase tracking-widest">Dashboard</span>
            </a>
            <a href="/news"
                class="flex items-center gap-4 px-4 py-4 <?php echo e(request()->is('news') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container-highest'); ?> transition-all duration-200 rounded-lg group">
                <span class="material-symbols-outlined group-hover:text-secondary">newspaper</span>
                <span class="font-label-bold text-label-bold uppercase tracking-widest">Kelola Berita</span>
            </a>
            <a href="/pertandingan"
                class="flex items-center gap-4 px-4 py-4 <?php echo e(request()->is('pertandingan') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container-highest'); ?> transition-all duration-200 rounded-lg group">
                <span class="material-symbols-outlined group-hover:text-secondary">calendar_month</span>
                <span class="font-label-bold text-label-bold uppercase tracking-widest">Kelola Pertandingan</span>
            </a>
            <a href="/klasemen"
                class="flex items-center gap-4 px-4 py-4 <?php echo e(request()->is('klasemen') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container-highest'); ?> transition-all duration-200 rounded-lg group">
                <span class="material-symbols-outlined group-hover:text-secondary">leaderboard</span>
                <span class="font-label-bold text-label-bold uppercase tracking-widest">Kelola Klasemen</span>
            </a>
        </nav>
        <div class="p-8 border-t border-outline-variant">
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit"
                    class="flex items-center gap-3 w-full px-4 py-3 text-red-400 hover:bg-red-500/20 rounded-lg transition-all">
                    <span class="material-symbols-outlined">logout</span>
                    <span class="font-label-bold text-sm uppercase">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 min-h-screen md:ml-72">
        <!-- HEADER dengan tombol hamburger -->
        <header
            class="w-full bg-black sticky top-0 z-40 px-4 md:px-margin-desktop py-4 flex justify-between items-center border-b border-outline-variant">
            <div class="flex items-center gap-3">
                <button id="menu-toggle"
                    class="md:hidden text-primary p-2 hover:bg-surface-container-highest rounded-lg">
                    <span class="material-symbols-outlined">menu</span>
                </button>
                <div class="flex flex-col">
                    <?php echo $__env->yieldContent('header_title', '<h2 class="font-headline-md text-headline-md text-primary uppercase">FIFA WORLD CUP 2026 Admin Panel</h2>'); ?>
                    <?php echo $__env->yieldContent('header_desc', '<p class="font-body-md text-body-md text-outline">Manage content and data for the biggest tournament.</p>'); ?>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2 bg-surface-container-high px-4 py-2 rounded-full">
                    <span class="material-symbols-outlined text-primary">person</span>
                    <span class="font-label-bold text-sm text-on-surface"><?php echo e(Auth::user()->name ?? 'Admin'); ?></span>
                </div>
            </div>
        </header>

        <!-- PAGE CONTENT -->
        <div class="px-4 md:px-margin-desktop py-12 max-w-container-max mx-auto w-full bg-black">
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>

    <script>
        document.querySelectorAll('button, a').forEach(el => {
            el.addEventListener('mousedown', () => {
                el.classList.add('scale-95');
                setTimeout(() => el.classList.remove('scale-95'), 150);
            });
        });

        // Toggle sidebar untuk mobile
        const menuToggle = document.getElementById('menu-toggle');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('mobile-sidebar-overlay');

        if (menuToggle && sidebar) {
            menuToggle.addEventListener('click', () => {
                sidebar.classList.toggle('-translate-x-full');
                if (overlay) overlay.classList.toggle('hidden');
            });

            if (overlay) {
                overlay.addEventListener('click', () => {
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('hidden');
                });
            }
        }

        // Tutup sidebar saat klik link di dalamnya (untuk mobile)
        sidebar.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 768) {
                    sidebar.classList.add('-translate-x-full');
                    if (overlay) overlay.classList.add('hidden');
                }
            });
        });
    </script>
</body>

</html><?php /**PATH C:\laragon\www\worldcup_news\resources\views/layouts/admin.blade.php ENDPATH**/ ?>