<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Data Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f3f7fc">

<div class="container py-5">

    <div class="card border-0 shadow-sm rounded-4 p-4 mx-auto"
         style="max-width:650px">

        <h3 class="text-primary fw-bold mb-4">
            <?php echo e(isset($guru) ? 'Edit Data Guru' : 'Tambah Data Guru'); ?>

        </h3>

        <form
            action="<?php echo e(isset($guru) ? route('admin.guru.update', $guru->id) : route('admin.guru.store')); ?>"
            method="POST"
            enctype="multipart/form-data">

            <?php echo csrf_field(); ?>

            <?php if(isset($guru)): ?>
                <?php echo method_field('PUT'); ?>
            <?php endif; ?>

            <div class="mb-3">
                <label class="form-label">Nama Guru</label>
                <input type="text" name="nama" class="form-control"
                       value="<?php echo e(old('nama', $guru->nama ?? '')); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">NIP</label>
                <input type="text" name="nip" class="form-control"
                       value="<?php echo e(old('nip', $guru->nip ?? '')); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Mata Pelajaran</label>
                <input type="text" name="mata_pelajaran" class="form-control"
                       value="<?php echo e(old('mata_pelajaran', $guru->mata_pelajaran ?? '')); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Jabatan</label>
                <input type="text" name="jabatan" class="form-control"
                       value="<?php echo e(old('jabatan', $guru->jabatan ?? 'Guru')); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control"
                       value="<?php echo e(old('email', $guru->email ?? '')); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">No HP</label>
                <input type="text" name="no_hp" class="form-control"
                       value="<?php echo e(old('no_hp', $guru->no_hp ?? '')); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Foto Guru</label>
                <input type="file" name="foto" class="form-control" accept="image/*">
                <?php if(isset($guru) && $guru->foto): ?>
                    <img src="<?php echo e(asset('storage/'.$guru->foto)); ?>"
                         width="90" class="mt-2 rounded">
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4"><?php echo e(old('deskripsi', $guru->deskripsi ?? '')); ?></textarea>
            </div>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <button type="submit" class="btn btn-primary">
                Simpan Data
            </button>

            <a href="<?php echo e(route('admin.guru.index')); ?>"
               class="btn btn-secondary">Batal</a>

        </form>

    </div>
</div>

</body>
</html><?php /**PATH C:\laragon\www\ujian_dewi\resources\views/admin/guru/form.blade.php ENDPATH**/ ?>