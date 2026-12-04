
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Portal PPLG</title>

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap"
          rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(135deg, #dceafa, #edf5fc, #c9def2);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 400px;
        }

        .logo {
            text-align: center;
            margin-bottom: 22px;
        }

        .logo-icon {
            width: 75px;
            height: 75px;
            margin: auto;
            border-radius: 23px;
            background: linear-gradient(135deg, #6e9fce, #315f91);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            font-weight: 900;
            box-shadow: 0 10px 25px rgba(49, 95, 145, 0.25);
        }

        .logo h2 {
            color: #315f91;
            font-size: 21px;
            margin-top: 13px;
        }

        .logo p {
            color: #8298ae;
            font-size: 11px;
            margin-top: 4px;
            letter-spacing: 1px;
        }

        .login-card {
            background: white;
            padding: 32px 27px;
            border-radius: 25px;
            box-shadow: 0 15px 40px rgba(56, 100, 145, 0.12);
        }

        .login-card h3 {
            color: #315f91;
            font-size: 23px;
            text-align: center;
            margin-bottom: 7px;
        }

        .subtitle {
            text-align: center;
            color: #91a2b4;
            font-size: 12px;
            margin-bottom: 27px;
        }

        .form-group {
            margin-bottom: 19px;
        }

        .form-group label {
            display: block;
            color: #45617d;
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #dce8f3;
            border-radius: 13px;
            background: #f6faff;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            color: #315f91;
            transition: 0.3s;
        }

        .form-group input:focus {
            border-color: #6e9fce;
            background: white;
            box-shadow: 0 0 0 3px rgba(110, 159, 206, 0.12);
        }

        .form-group input::placeholder {
            color: #b0bdca;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 13px;
            background: linear-gradient(135deg, #79a9d5, #376b9e);
            color: white;
            font-family: inherit;
            font-size: 14px;
            font-weight: 900;
            cursor: pointer;
            box-shadow: 0 7px 17px rgba(55, 107, 158, 0.22);
            transition: 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(55, 107, 158, 0.28);
        }

        .error-message {
            background: #fff0f0;
            color: #c75c68;
            border: 1px solid #f5d5d9;
            border-radius: 12px;
            padding: 11px;
            font-size: 12px;
            margin-bottom: 18px;
        }

        .footer {
            text-align: center;
            color: #91a2b4;
            font-size: 10px;
            margin-top: 23px;
        }

        @media (max-width: 400px) {
            .login-card {
                padding: 27px 21px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <div class="logo">
        <div class="logo-icon">P</div>

        <h2>PORTAL PPLG</h2>

        <p>SMK NEGERI 4 TASIKMALAYA</p>
    </div>

    <div class="login-card">

        <h3>Selamat Datang!</h3>

        <p class="subtitle">
            Silakan login untuk melanjutkan
        </p>

        <?php if($errors->any()): ?>
            <div class="error-message">
                <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('proses_login')); ?>">

            <?php echo csrf_field(); ?>

            <div class="form-group">

                <label>Email Address</label>

                <input
                    type="email"
                    name="email"
                    placeholder="Masukkan email kamu"
                    value="<?php echo e(old('email')); ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >

            </div>

            <button type="submit" class="btn-login">
                Masuk Sekarang →
            </button>

        </form>

    </div>

    <div class="footer">
        © 2026 Portal Informasi PPLG
        <br>
        SMK Negeri 4 Tasikmalaya
    </div>

</div>

</body>
</html>

<?php /**PATH C:\laragon\www\ujiandewi\resources\views/auth/login.blade.php ENDPATH**/ ?>