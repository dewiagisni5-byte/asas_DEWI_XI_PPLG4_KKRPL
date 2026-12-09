<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?php echo $__env->yieldContent('title', 'Profil PPLG'); ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3f7fc;
            font-family: Arial, sans-serif;
            color: #34445b;
            padding-bottom: 85px;
        }

        .navbar {
            background: white;
            border-bottom: 1px solid #e1eaf5;
        }

        .navbar-brand {
            color: #2563eb;
            font-weight: bold;
        }

        .main-card {
            background: white;
            border: 1px solid #dce8f3;
            border-radius: 22px;
            padding: 22px;
            margin-bottom: 18px;
            box-shadow: 0 4px 15px #dce8f355;
        }

        .hero {
            background: linear-gradient(135deg, #dbeafe, #eff6ff, #bfdbfe);
            border-radius: 22px;
            padding: 30px 22px;
            min-height: 160px;
        }

        .section-title {
            color: #2563eb;
            font-weight: bold;
        }

        .teacher-img {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            object-fit: cover;
            background: #dbeafe;
        }

        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: white;
            border-top: 1px solid #dce8f3;
            display: flex;
            justify-content: space-around;
            padding: 12px 5px;
            z-index: 1000;
        }

        .bottom-nav a {
            color: #64748b;
            text-decoration: none;
            font-size: 12px;
            text-align: center;
        }

        .bottom-nav a.active {
            color: #0891b2;
            font-weight: bold;
        }

        .btn-blue {
            background: #60a5fa;
            color: white;
            border-radius: 12px;
            border: none;
            padding: 10px 18px;
        }

        .btn-blue:hover {
            background: #2563eb;
            color: white;
        }

        @media(min-width: 768px) {
            .content {
                max-width: 900px;
                margin: auto;
            }
        }
    </style>
</head>

<body>

    
    <nav class="navbar navbar-expand-lg">
        <div class="container">

            <a class="navbar-brand" href="<?php echo e(route('home')); ?>">
                PPLG SMKN 4
            </a>

            
            <div class="d-flex align-items-center gap-2">

                <?php if(auth()->guard()->guest()): ?>
                    <a href="<?php echo e(route('login')); ?>"
                       class="btn btn-outline-primary btn-sm">
                        Login Admin
                    </a>
                <?php endif; ?>

                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->role === 'admin'): ?>

                        <a href="<?php echo e(route('admin.dashboard')); ?>"
                           class="btn btn-primary btn-sm">
                            Dashboard Admin
                        </a>

                        <form action="<?php echo e(route('logout')); ?>" method="POST">
                            <?php echo csrf_field(); ?>

                            <button type="submit"
                                    class="btn btn-outline-danger btn-sm">
                                Logout
                            </button>
                        </form>

                    <?php endif; ?>
                <?php endif; ?>

            </div>

        </div>
    </nav>

    
    <div class="container content py-4">
        <?php echo $__env->yieldContent('content'); ?>
    </div>

    
    <div class="bottom-nav">

        <a href="<?php echo e(route('home')); ?>"
           class="<?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">
            🏠
            <br>
            Home
        </a>

        <a href="<?php echo e(route('data-guru')); ?>"
           class="<?php echo e(request()->routeIs('data-guru') || request()->routeIs('detail-guru') ? 'active' : ''); ?>">
            👨‍🏫
            <br>
            Data Guru
        </a>

        <a href="<?php echo e(route('profil')); ?>"
           class="<?php echo e(request()->routeIs('profil') ? 'active' : ''); ?>">
            👤
            <br>
            Profil
        </a>

    </div>

</body>
</html>
<?php /**PATH C:\laragon\www\ujian_dewi\resources\views/layouts/utama.blade.php ENDPATH**/ ?>