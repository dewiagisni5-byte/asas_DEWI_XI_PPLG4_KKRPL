

<?php $__env->startSection('title', 'Detail Guru'); ?>

<?php $__env->startSection('content'); ?>

<a href="<?php echo e(route('data-guru')); ?>"
   class="text-decoration-none text-secondary">
    ← Kembali
</a>

<div class="main-card text-center mt-3">

    <?php if($guru->foto): ?>
        <img src="<?php echo e(asset('storage/'.$guru->foto)); ?>"
             class="rounded-circle mb-3"
             style="width:110px;height:110px;object-fit:cover;">
    <?php else: ?>
        <div class="teacher-img mx-auto mb-3"
             style="width:110px;height:110px;font-size:40px;">
            👨‍🏫
        </div>
    <?php endif; ?>

    <h4 class="fw-bold"><?php echo e($guru->nama); ?></h4>
    <p class="text-secondary"><?php echo e($guru->jabatan); ?></p>

</div>

<div class="main-card">

    <p><strong>Nama Guru:</strong><br><?php echo e($guru->nama); ?></p>

    <hr>

    <p><strong>NIP:</strong><br><?php echo e($guru->nip ?? '-'); ?></p>

    <hr>

    <p><strong>Mata Pelajaran:</strong><br>
        <?php echo e($guru->mata_pelajaran); ?>

    </p>

    <hr>

    <p><strong>Jabatan:</strong><br><?php echo e($guru->jabatan); ?></p>

    <hr>

    <p><strong>Email:</strong><br><?php echo e($guru->email ?? '-'); ?></p>

    <hr>

    <p><strong>No HP:</strong><br><?php echo e($guru->no_hp ?? '-'); ?></p>

    <hr>

    <p><strong>Deskripsi:</strong><br>
        <?php echo e($guru->deskripsi ?? '-'); ?>

    </p>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.utama', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\ujian_dewi\resources\views/halaman/detail-guru.blade.php ENDPATH**/ ?>