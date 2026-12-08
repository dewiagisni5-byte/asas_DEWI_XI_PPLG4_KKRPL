<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #dbeafe, #eff6ff, #bfdbfe);
            font-family: 'Segoe UI', sans-serif;
        }

        .login-card {
            width: 25rem;
            background: #ffffff;
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(59, 130, 246, 0.15);
        }

        .card-title {
            color: #2563eb;
            font-size: 27px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .form-label {
            color: #334155;
            font-weight: 600;
        }

        .form-control {
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            padding: 12px;
        }

        .form-control:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 0 0.2rem rgba(96, 165, 250, 0.2);
        }

        .btn-login {
            background: #3b82f6;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #2563eb;
            color: white;
        }

        .login-subtitle {
            color: #94a3b8;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger text-center">
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

    <div class="container min-vh-100 d-flex justify-content-center align-items-center">

        <div class="card login-card p-4">

            <div class="card-body">

                <h5 class="card-title text-center mb-2">
                    LOGIN
                </h5>

                <p class="login-subtitle text-center mb-4">
                    Silakan masuk ke akun Anda
                </p>

                <form method="POST" action="<?php echo e(route('proses_login')); ?>">
                    <?php echo csrf_field(); ?>

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input
                            name="email"
                            type="email"
                            class="form-control"
                            placeholder="Masukkan email"
                            required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input
                            name="password"
                            type="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            required>
                    </div>

                    <button class="btn btn-login w-100" type="submit">
                        Masuk
                    </button>

                </form>

            </div>
        </div>

    </div>

</body>
</html><?php /**PATH C:\laragon\www\dewiasas\resources\views/auth/login.blade.php ENDPATH**/ ?>