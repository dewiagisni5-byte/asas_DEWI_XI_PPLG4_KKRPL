

<?php $__env->startSection('title', 'Data Guru'); ?>

<?php $__env->startSection('content'); ?>

<div class="hero mb-4">
    <h3 class="fw-bold">Data Guru</h3>
    <p>Guru Jurusan PPLG SMKN 4 Tasikmalaya</p>
</div>

<div class="main-card">
    <?php $__empty_1 = true; $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

        <a href="<?php echo e(route('detail-guru', $guru->id)); ?>"
           class="text-decoration-none text-dark">

            <div class="d-flex align-items-center gap-3 border rounded-4 p-3 mb-3">

                <?php if($guru->foto): ?>
                    <img src="<?php echo e(asset('storage/'.$guru->foto)); ?>"
                         class="teacher-img">
                <?php else: ?>
                    <div class="teacher-img d-flex align-items-center justify-content-center">
                        👨‍🏫
                    </div>
                <?php endif; ?>

                <div class="flex-grow-1">
                    <strong><?php echo e($guru->nama); ?></strong>
                    <p class="small text-secondary mb-0">
                        <?php echo e($guru->mata_pelajaran); ?>

                    </p>
                </div>

                <span>›</span>
            </div>
        </a>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-center">Data guru belum tersedia.</p>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.utama', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\ujian_dewi\resources\views/halaman/data-guru.blade.php ENDPATH**/ ?>