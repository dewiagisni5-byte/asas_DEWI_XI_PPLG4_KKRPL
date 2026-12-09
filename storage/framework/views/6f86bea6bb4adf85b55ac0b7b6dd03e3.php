

<?php $__env->startSection('title', 'Profil PPLG'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .profile-wrapper {
        background: white;
        border-radius: 24px;
        border: 1px solid #e3edfa;
        box-shadow: 0 6px 24px #dce8f366;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .profile-top {
        background: linear-gradient(135deg, #dbeafe, #eff6ff, #bfdbfe);
        padding: 32px 24px 26px;
        text-align: center;
        border-bottom: 1px solid #dce8f3;
    }

    .profile-avatar {
        width: 115px;
        height: 115px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid white;
        box-shadow: 0 5px 18px #6488bb33;
    }

    .profile-sub-banner {
        background: #f8fbff;
        padding: 18px 24px;
        border-bottom: 1px solid #e8f0fa;
    }

    .profile-body {
        padding: 8px 24px 20px;
    }

    .profile-section {
        padding: 18px 0;
        border-bottom: 1px solid #eef3f9;
    }

    .profile-section:last-child {
        border-bottom: none;
        padding-bottom: 4px;
    }

    .profile-section h5 {
        color: #2563eb;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .identity-item {
        background: #f4f8ff;
        padding: 14px 16px;
        border-radius: 14px;
        margin-bottom: 10px;
    }

    .identity-item:last-child {
        margin-bottom: 0;
    }

    .identity-item small {
        color: #8292aa;
        display: block;
        margin-bottom: 4px;
    }

    .identity-item strong {
        color: #34547d;
    }

    .profile-description {
        color: #64748b;
        line-height: 1.8;
    }
</style>


<?php if(session('success')): ?>
    <div class="alert alert-success">
        <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>

<div class="profile-wrapper">

    
    <div class="profile-top">

        <img src="<?php echo e(public_path('images/profil.jpg')); ?>"
             class="profile-avatar"
             alt="Foto Profil">

        <h3 class="fw-bold mt-3 mb-1" style="color:#1e40af;">
            Profil PPLG
        </h3>

        <p class="text-secondary mb-0">
            Profil Jurusan PPLG SMKN 4 Tasikmalaya
        </p>

    </div>

    
    <div class="profile-sub-banner">

        <h4 class="fw-bold text-primary mb-1">
            <?php echo e($profil->nama_jurusan ?? 'PPLG'); ?>

        </h4>

        <p class="text-secondary mb-0">
            <?php echo e($profil->nama_sekolah ?? 'SMK Negeri 4 Tasikmalaya'); ?>

        </p>

    </div>

    <div class="profile-body">

        
        <?php if(auth()->guard()->check()): ?>
            <div class="profile-section">

                <h5>👤 Identitas Pribadi</h5>

                <div class="identity-item">
                    <small>Nama Lengkap</small>
                    <strong><?php echo e(auth()->user()->name ?? 'Nama Pengguna'); ?></strong>
                </div>

                <div class="identity-item">
                    <small>Kelas</small>
                    <strong>XI PPLG</strong>
                </div>

                <div class="identity-item">
                    <small>Jurusan</small>
                    <strong>Pengembangan Perangkat Lunak dan Gim</strong>
                </div>

                <div class="identity-item">
                    <small>Sekolah</small>
                    <strong>SMK Negeri 4 Tasikmalaya</strong>
                </div>

                <div class="identity-item">
                    <small>Status</small>
                    <strong>Pelajar</strong>
                </div>

            </div>
        <?php endif; ?>

        
        <div class="profile-section">

            <h5>💻 Tentang PPLG</h5>

            <p class="profile-description mb-0">
                <?php echo e($profil->deskripsi ?? 'Informasi profil belum tersedia.'); ?>

            </p>

        </div>

        
        <div class="profile-section">

            <h5>🌟 Visi</h5>

            <p class="profile-description mb-0">
                <?php echo e($profil->visi ?? 'Informasi visi belum tersedia.'); ?>

            </p>

        </div>

        
        <div class="profile-section">

            <h5>🎯 Misi</h5>

            <p class="profile-description mb-0">
                <?php echo e($profil->misi ?? 'Informasi misi belum tersedia.'); ?>

            </p>

        </div>

        
        <div class="profile-section">

            <h5>🏫 Tentang Sekolah</h5>

            <p class="profile-description mb-0">
                SMK Negeri 4 Tasikmalaya merupakan tempat pendidikan
                dan pengembangan keterampilan untuk mempersiapkan
                peserta didik menghadapi perkembangan dunia kerja
                dan teknologi.
            </p>

        </div>

    </div>

</div>


<?php if(auth()->guard()->check()): ?>
    <?php if(auth()->user()->role === 'admin'): ?>

        <div class="text-end mb-4">

            <a href="<?php echo e(route('admin.profil.edit')); ?>"
               class="btn btn-primary rounded-3 px-4">

                ✏️ Edit Profil PPLG

            </a>

        </div>

    <?php endif; ?>
<?php endif; ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.utama', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\ujian_dewi\resources\views/halaman/profil.blade.php ENDPATH**/ ?>