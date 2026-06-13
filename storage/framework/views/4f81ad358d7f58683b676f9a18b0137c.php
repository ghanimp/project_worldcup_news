<!DOCTYPE html>
<html>

<head>
    <title>Tim Peserta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="container mt-5">

        <h1 class="mb-4">🌎 Tim Peserta World Cup</h1>

        <div class="row">

            <?php $__currentLoopData = $teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                <div class="col-md-4 mb-3">

                    <div class="card">

                        <div class="card-body">

                            <h5><?php echo e($team->name); ?></h5>

                            <p>
                                Pelatih: <?php echo e($team->coach); ?>

                            </p>

                            <p>
                                Grup: <?php echo e($team->group_name); ?>

                            </p>

                        </div>

                    </div>

                </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </div>

    </div>

    <?php echo $__env->make('layouts.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

</body>

</html><?php /**PATH C:\laragon\www\worldcup_news\resources\views/public/teams.blade.php ENDPATH**/ ?>