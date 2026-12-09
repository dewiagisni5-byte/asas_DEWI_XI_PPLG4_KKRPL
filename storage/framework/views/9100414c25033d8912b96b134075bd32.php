<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard Admin PPLG</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3f7fc;
            font-family: Arial, sans-serif;
            color: #34445b;
        }

        .sidebar {
            background: #dbeafe;
            min-height: 100vh;
            padding: 25px 15px;
        }

        .sidebar a {
            display: block;
            padding: 13px;
            color: #315783;
            text-decoration: none;
            border-radius: 12px;
            margin-bottom: 10px;
        }

        .sidebar a:hover {
            background: white;
        }

        .card-box {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 4px 15px #dce8f355;
        }

        .blue {
            color: #2563eb;
        }

        .btn-blue {
            background: #60a5fa;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px 18px;
        }

        .btn-blue:hover {
            background: #2563eb;
            color: white;
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        
        <div class="col-md-3 col-lg-2 sidebar">

            <h5 class="fw-bold blue mb-4">
                ADMIN PPLG
            </h5>

            <a href="<?php echo e(route('admin.dashboard')); ?>">
                🏠 Dashboard
            </a>

            <a href="<?php echo e(route('admin.guru.index')); ?>">
                👨‍🏫 Data Guru
            </a>

            <a href="<?php echo e(route('home')); ?>">
                🌐 Lihat Website
            </a>

            <form action="<?php echo e(route('logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <button type="submit"
                        class="btn btn-danger w-100 mt-3">
                    Logout
                </button>
            </form>

        </div>

        
        <div class="col-md-9 col-lg-10 p-4">

            <h3 class="fw-bold blue">
                Dashboard Admin
            </h3>

            <p>
                Selamat datang,
                <?php echo e(auth()->user()->name); ?>!
            </p>

            
            <?php if(session('success')): ?>
                <div class="alert alert-success">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            
            <div class="row mt-4 g-3">

                
                <div class="col-md-6">

                    <div class="card-box">

                        <h6 class="text-secondary">
                            Jumlah Data Guru
                        </h6>

                        <h1 class="blue fw-bold">
                            <?php echo e($jumlahGuru); ?>

                        </h1>

                        <a href="<?php echo e(route('admin.guru.index')); ?>"
                           class="btn btn-blue">
                            Kelola Data Guru
                        </a>

                    </div>

                </div>

                
                <div class="col-md-6">

                    <div class="card-box">

                        <h6 class="text-secondary">
                            Status Admin
                        </h6>

                        <h4 class="text-success fw-bold">
                            Aktif
                        </h4>

                        <p class="mb-0">
                            Kamu berhasil masuk sebagai Administrator.
                        </p>

                    </div>

                </div>

            </div>

            
            <div class="card-box mt-4">

                <h5 class="blue fw-bold">
                    Informasi Website
                </h5>

                <p class="mb-0">
                    Selamat datang di halaman pengelolaan
                    Website Profil PPLG SMK Negeri 4 Tasikmalaya.
                    Melalui halaman ini Admin dapat mengelola
                    data guru dan informasi website.
                </p>

            </div>

        </div>

    </div>
</div>

</body>
</html>
<?php /**PATH C:\laragon\www\ujian_dewi\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>