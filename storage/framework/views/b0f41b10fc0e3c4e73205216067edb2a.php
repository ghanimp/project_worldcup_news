<!DOCTYPE html>
<html>

<head>
    <title>Tambah Tim</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">

        <h1>Tambah Tim Peserta</h1>

        <form action="<?php echo e(route('teams.store')); ?>" method="POST">

            <?php echo csrf_field(); ?>

            <div class="mb-3">
                <label>Nama Tim</label>
                <input type="text" name="name" class="form-control">
            </div>

            <div class="mb-3">
                <label>Pelatih</label>
                <input type="text" name="coach" class="form-control">
            </div>

            <div class="mb-3">
                <label>Grup</label>
                <input type="text" name="group_name" class="form-control">
            </div>

            <div class="mb-3">
                <label>Bendera (URL atau Emoji)</label>
                <input type="text" name="flag" class="form-control">
            </div>

            <button type="submit" class="btn btn-success">
                Simpan
            </button>

        </form>

    </div>

</body>

</html><?php /**PATH C:\laragon\www\worldcup_news\resources\views/teams/create.blade.php ENDPATH**/ ?>