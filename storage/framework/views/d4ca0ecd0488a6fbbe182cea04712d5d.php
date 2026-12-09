

<?php $__env->startSection('title', 'Beranda PPLG'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .hero {
        background: linear-gradient(135deg, #0d6efd, #0a58ca);
        color: #fff;
        padding: 2rem;
        border-radius: 12px;
    }

    .main-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.25rem;
    }

    .section-title {
        font-weight: 700;
        margin-bottom: 0.75rem;
    }

    .teacher-img {
        width: 52px;
        height: 52px;
        object-fit: cover;
        border-radius: 50%;
        background: #f1f5f9;
        flex-shrink: 0;
    }

    .btn-blue {
        background-color: #0d6efd;
        color: #fff;
        border: none;
        padding: 0.45rem 1rem;
        border-radius: 8px;
        text-decoration: none;
        display: inline-block;
    }

    .btn-blue:hover {
        background-color: #0b5ed7;
        color: #fff;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="hero mb-4">
    <h3 class="fw-bold">JURUSAN PPLG</h3>
    <p>Pengembangan Perangkat Lunak dan Gim</p>
    <p class="mb-0">SMK Negeri 4 Tasikmalaya</p>
</div>

<div class="main-card">
    <h5 class="section-title">Fasilitas Kami</h5>
    <div class="row text-center mt-3">
        <div class="col-4">
            <div class="fs-4">💻</div>
            <p class="small mb-0">Laboratorium Komputer</p>
        </div>
        <div class="col-4">
            <div class="fs-4">📶</div>
            <p class="small mb-0">Internet</p>
        </div>
        <div class="col-4">
            <div class="fs-4">📚</div>
            <p class="small mb-0">Ruang Belajar</p>
        </div>
    </div>
</div>

<div class="main-card">
    <h5 class="section-title">Tentang PPLG</h5>
    <p class="mb-0">
        PPLG merupakan jurusan yang mempelajari
        pengembangan perangkat lunak, pemrograman,
        desain aplikasi, website, dan gim.
    </p>
</div>

<div class="main-card">
    <h5 class="section-title">Kegiatan Kami</h5>
    <p class="mb-0">
        Siswa PPLG belajar membuat website,
        aplikasi, dan mengembangkan kreativitas
        dalam bidang teknologi.
    </p>
</div>

<div class="main-card">
    <h5 class="section-title">Guru PPLG</h5>

    <?php $__empty_1 = true; $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="d-flex align-items-center gap-3 mb-3">
            <?php if($guru->foto): ?>
                <img src="<?php echo e(asset('storage/'.$guru->foto)); ?>"
                     alt="<?php echo e($guru->nama); ?>"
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

            <a href="<?php echo e(route('detail-guru', $guru->id)); ?>" class="text-decoration-none fs-5">›</a>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-secondary">Belum ada data guru.</p>
    <?php endif; ?>

    <a href="<?php echo e(route('data-guru')); ?>" class="btn btn-blue">
        Lihat Semua Guru
    </a>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.utama', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\ujian_dewi\resources\views/halaman/home.blade.php ENDPATH**/ ?>