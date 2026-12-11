

<?php $__env->startSection('title', 'Edit Profil PPLG'); ?>

<?php $__env->startSection('content'); ?>

<div class="main-card">
    <h3 class="section-title mb-3">Edit Profil PPLG</h3>
    <p class="text-secondary">Ubah informasi profil jurusan di bawah ini.</p>

    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div><?php echo e($error); ?></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('admin.profil.update')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="mb-3">
            <label class="form-label">Nama Jurusan</label>
            <input type="text" name="nama_jurusan"
                class="form-control"
                value="<?php echo e(old('nama_jurusan', $profil->nama_jurusan ?? '')); ?>"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Sekolah</label>
            <input type="text" name="nama_sekolah"
                class="form-control"
                value="<?php echo e(old('nama_sekolah', $profil->nama_sekolah ?? '')); ?>"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="4"><?php echo e(old('deskripsi', $profil->deskripsi ?? '')); ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Visi</label>
            <textarea name="visi" class="form-control" rows="3"><?php echo e(old('visi', $profil->visi ?? '')); ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Misi</label>
            <textarea name="misi" class="form-control" rows="4"><?php echo e(old('misi', $profil->misi ?? '')); ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Perubahan
        </button>

        <a href="<?php echo e(route('profil')); ?>" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.utama', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\ujian_dewi\resources\views/admin/profil/edit.blade.php ENDPATH**/ ?>