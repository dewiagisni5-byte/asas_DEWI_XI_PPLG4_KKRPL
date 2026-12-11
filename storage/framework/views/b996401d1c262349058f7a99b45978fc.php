<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Data Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f3f7fc">

<div class="container py-4">

    <h3 class="fw-bold text-primary">Kelola Data Guru</h3>
    <p>Admin dapat menambah, mengedit, dan menghapus data guru.</p>

    <a href="<?php echo e(route('admin.dashboard')); ?>"
       class="btn btn-secondary mb-3">Kembali</a>

    <a href="<?php echo e(route('admin.guru.create')); ?>"
       class="btn btn-primary mb-3">+ Tambah Guru</a>

    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4 p-3">

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Guru</th>
                        <th>Mata Pelajaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($loop->iteration); ?></td>

                        <td>
                            <?php if($guru->foto): ?>
                                <img src="<?php echo e(asset('storage/'.$guru->foto)); ?>"
                                     width="55" height="55"
                                     style="object-fit:cover;border-radius:50%">
                            <?php else: ?>
                                👨‍🏫
                            <?php endif; ?>
                        </td>

                        <td><?php echo e($guru->nama); ?></td>
                        <td><?php echo e($guru->mata_pelajaran); ?></td>

                        <td>
                            <a href="<?php echo e(route('admin.guru.edit', $guru->id)); ?>"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="<?php echo e(route('admin.guru.destroy', $guru->id)); ?>"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus guru ini?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>

                                <button class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center">
                            Belum ada data guru.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>

            </table>
        </div>
    </div>

</div>
</body>
</html>
<?php /**PATH C:\laragon\www\ujian_dewi\resources\views/admin/guru/index.blade.php ENDPATH**/ ?>