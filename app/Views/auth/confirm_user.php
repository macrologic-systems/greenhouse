<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Forgot Password - Greenhouse Management</title>
    <link href="<?= base_url('assets/css/argon-dashboard.min.css') ?>" rel="stylesheet" />
    <style>
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            max-width: 450px;
            width: 100%;
        }

        .login-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 15px 15px 0 0;
            text-align: center;
        }

        .login-header h2 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
        }

        .login-header p {
            margin: 10px 0 0 0;
            font-size: 14px;
            opacity: 0.9;
        }

        .login-body {
            padding: 40px;
        }

        .info-box {
            background: #f0f4ff;
            border-left: 4px solid #667eea;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 25px;
            font-size: 13px;
            color: #555;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            display: block;
        }

        .form-control {
            height: 45px;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px 15px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            outline: none;
        }

        .btn-submit {
            width: 100%;
            height: 45px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }

        .back-link a:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            border-left: 4px solid;
        }

        .alert-danger {
            background: #fee;
            border-color: #dc3545;
            color: #721c24;
        }

        .alert-success {
            background: #efe;
            border-color: #28a745;
            color: #155724;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2><i class="ni ni-key-25 me-2"></i>Forgot Password</h2>
                <p>Reset your password with OTP verification</p>
            </div>

            <div class="login-body">
                <?php if (session()->has('error')): ?>
                    <div class="alert alert-danger">
                        <i class="ni ni-fat-remove me-2"></i><?= session('error') ?>
                    </div>
                <?php endif; ?>

                <?php if (session()->has('success')): ?>
                    <div class="alert alert-success">
                        <i class="ni ni-check-bold me-2"></i><?= session('success') ?>
                    </div>
                <?php endif; ?>

                <div class="info-box">
                    <strong><i class="ni ni-info-circle me-2"></i>How it works:</strong><br>
                    Enter your username and we'll send a 4-digit OTP code to your registered phone number. Use this code to verify your identity and reset your password.
                </div>

                <form method="POST" action="<?= route_to('auth.confirm_user') ?>">
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label class="form-label">Username</label>
                        <input 
                            type="text" 
                            name="username" 
                            class="form-control" 
                            placeholder="Enter your username"
                            required 
                            autofocus
                        >
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="ni ni-send me-2"></i>Send OTP Code
                    </button>
                </form>

                <div class="back-link">
                    <a href="<?= route_to('auth.login') ?>">
                        <i class="ni ni-fat-remove me-1"></i>Back to Login
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .info-text {
            color: #666;
            font-size: 13px;
            margin-bottom: 20px;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2>Reset Password</h2>
                <p>Greenhouse Management System</p>
            </div>

            <div class="login-body">
                <!-- Display Error Message -->
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="ni ni-fat-remove"></i>
                        <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <p class="info-text">
                    Enter your username to receive password reset instructions.
                </p>

                <!-- Forgot Password Form -->
                <form method="post" action="<?= route_to('auth.confirm_user') ?>" novalidate>
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label for="username" class="form-label">Username</label>
                        <input
                            type="text"
                            class="form-control"
                            id="username"
                            name="username"
                            placeholder="Enter your username"
                            value="<?= old('username') ?>"
                            required
                            autofocus
                        >
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="ni ni-send"></i> Continue
                    </button>
                </form>

                <div class="back-link">
                    <a href="<?= route_to('auth.login') ?>">
                        <i class="ni ni-bold-left"></i> Back to Login
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= base_url('assets/js/bootstrap.min.js') ?>"></script>
</body>

</html>
