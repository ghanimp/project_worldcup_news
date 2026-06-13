

<?php $__env->startSection('content'); ?>

    <!DOCTYPE html>
    <html>

    <head>
        <title>Tim Peserta</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>

    <body>

        <div class="container mt-5">

            <h1>🌎 Tim Peserta World Cup</h1>

            <a href="<?php echo e(route('teams.create')); ?>" class="btn btn-primary mb-3">
                Tambah Tim
            </a>

            <?php $__empty_1 = true; $__currentLoopData = $teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                <div class="card mb-3">
                    <div class="card-body">

                        <h4><?php echo e($team->name); ?></h4>

                        <p>Pelatih: <?php echo e($team->coach); ?></p>

                        <p>Grup: <?php echo e($team->group_name); ?></p>

                        <a href="<?php echo e(route('teams.edit', $team->id)); ?>" class="btn btn-warning">
                            Edit
                        </a>

                        <form action="<?php echo e(route('teams.destroy', $team->id)); ?>" method="POST" style="display:inline">

                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>

                            <button class="btn btn-danger">
                                Hapus
                            </button>

                        </form>

                    </div>
                </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                <div class="alert alert-info">
                    Belum ada tim.
                </div>

            <?php endif; ?>

        </div>

    </body>

    </html>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\worldcup_news\resources\views/teams/index.blade.php ENDPATH**/ ?>