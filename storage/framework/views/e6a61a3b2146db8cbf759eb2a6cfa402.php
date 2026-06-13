<!DOCTYPE html>
<html class="dark" lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klasemen World Cup 2026 | FIFA World Cup 2026</title>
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

        .scrollbar-thin::-webkit-scrollbar {
            height: 4px;
        }

        .scrollbar-thin::-webkit-scrollbar-track {
            background: #2a2a2a;
            border-radius: 10px;
        }

        .scrollbar-thin::-webkit-scrollbar-thumb {
            background: #5a3393;
            border-radius: 10px;
        }
    </style>
</head>

<body class="bg-background text-on-background selection:bg-tertiary selection:text-on-tertiary">

    <?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <main class="max-w-container-max mx-auto px-margin-desktop py-12">
        <!-- Hero Header -->
        <section class="mb-12 relative overflow-hidden h-48 flex items-center bg-surface-container-lowest rounded-xl">
            <div class="relative z-10 px-6">
                <h1 class="font-headline-lg text-headline-lg uppercase text-on-background">Klasemen World Cup 2026</h1>
                <p class="font-body-lg text-body-lg text-tertiary">FASE GRUP</p>
            </div>
            <div class="absolute right-0 bottom-0 p-6">
                <span
                    class="font-display-26 text-surface-container-highest text-[120px] leading-none opacity-10">WORLDCUP NEWS</span>
            </div>
        </section>

        <?php
            $groups = $klasemen->groupBy('group_name')->keys()->sort()->values();
        ?>

        <!-- Group Tabs - Horizontal Scroll -->
        <div class="overflow-x-auto scrollbar-thin pb-3 mb-8">
            <div class="flex gap-2 min-w-max">
                <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button data-group="<?php echo e($group); ?>"
                        class="group-tab px-5 py-2 font-label-bold uppercase rounded-lg transition-all whitespace-nowrap
                            <?php echo e($loop->first ? 'bg-tertiary text-on-tertiary' : 'bg-surface-container-high text-on-surface-variant hover:bg-surface-container-highest'); ?>">
                        Grup <?php echo e($group); ?>

                    </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <!-- Dynamic Tables -->
        <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupIdx => $groupName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $teams = $klasemen->where('group_name', $groupName)->sortByDesc('points')->sortByDesc('goal_difference')->values();
            ?>
            <div class="group-table-container" data-group="<?php echo e($groupName); ?>"
                style="<?php echo e($groupIdx === 0 ? 'display: block;' : 'display: none;'); ?>">
                <div class="bg-surface border border-outline-variant rounded-xl overflow-hidden">
                    <div class="bg-surface-container-low px-6 py-4 border-b border-outline-variant">
                        <h2 class="font-headline-md text-headline-md uppercase">Grup <?php echo e($groupName); ?></h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead
                                class="bg-surface-container-high text-on-surface-variant font-label-bold uppercase text-xs tracking-wider">
                                <tr>
                                    <th class="px-4 py-3 text-center w-12">#</th>
                                    <th class="px-4 py-3">Tim</th>
                                    <th class="px-4 py-3 text-center w-12">T</th>
                                    <th class="px-4 py-3 text-center w-12">M</th>
                                    <th class="px-4 py-3 text-center w-12">S</th>
                                    <th class="px-4 py-3 text-center w-12">K</th>
                                    <th class="px-4 py-3 text-center w-12">GM</th>
                                    <th class="px-4 py-3 text-center w-12">GK</th>
                                    <th class="px-4 py-3 text-center w-12">SG</th>
                                    <th class="px-4 py-3 text-center w-16">Poin</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant">
                                <?php $__currentLoopData = $teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $rowClass = '';
                                        if ($index == 0 || $index == 1) {
                                            $rowClass = 'bg-blue-900/30';
                                        } elseif ($index == 2) {
                                            $rowClass = 'bg-orange-900/30';
                                        }
                                    ?>
                                    <tr class="hover:bg-surface-container-high transition-colors <?php echo e($rowClass); ?>">
                                        <td class="px-4 py-3 text-center font-label-bold"><?php echo e($index + 1); ?></td>
                                        <td class="px-4 py-3 font-label-bold uppercase tracking-wide"><?php echo e($team->team); ?></td>
                                        <td class="px-4 py-3 text-center"><?php echo e($team->played); ?></td>
                                        <td class="px-4 py-3 text-center"><?php echo e($team->win); ?></td>
                                        <td class="px-4 py-3 text-center"><?php echo e($team->draw); ?></td>
                                        <td class="px-4 py-3 text-center"><?php echo e($team->loss); ?></td>
                                        <td class="px-4 py-3 text-center"><?php echo e($team->goals_for); ?></td>
                                        <td class="px-4 py-3 text-center"><?php echo e($team->goals_against); ?></td>
                                        <td
                                            class="px-4 py-3 text-center <?php echo e($team->goal_difference >= 0 ? 'text-tertiary' : 'text-error'); ?>">
                                            <?php echo e($team->goal_difference); ?></td>
                                        <td class="px-4 py-3 text-center">
                                            <span
                                                class="bg-tertiary text-on-tertiary font-label-bold px-2 py-1 rounded-full text-sm"><?php echo e($team->points); ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <!-- Legend -->
        <div class="mt-8 pt-6 border-t border-outline-variant flex flex-wrap justify-center gap-6 text-sm">
            <div class="flex items-center gap-2">
                <div class="w-5 h-5 bg-blue-900/30 rounded"></div>
                <span class="text-on-surface-variant">Lolos ke babak 32 besar</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="w-5 h-5 bg-orange-900/30 rounded"></div>
                <span class="text-on-surface-variant">Kemungkinan lolos babak 32 besar</span>
            </div>
        </div>
    </main>

    <?php echo $__env->make('layouts.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <script>
        // Tab switching
        const tabs = document.querySelectorAll('.group-tab');
        const containers = document.querySelectorAll('.group-table-container');

        if (tabs.length && containers.length) {
            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    const group = tab.getAttribute('data-group');
                    tabs.forEach(t => {
                        t.classList.remove('bg-tertiary', 'text-on-tertiary');
                        t.classList.add('bg-surface-container-high', 'text-on-surface-variant');
                    });
                    tab.classList.remove('bg-surface-container-high', 'text-on-surface-variant');
                    tab.classList.add('bg-tertiary', 'text-on-tertiary');
                    containers.forEach(container => {
                        container.style.display = container.getAttribute('data-group') === group ? 'block' : 'none';
                    });
                });
            });
        }
    </script>
</body>

</html><?php /**PATH C:\laragon\www\worldcup_news\resources\views/public/klasemen.blade.php ENDPATH**/ ?>