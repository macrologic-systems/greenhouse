<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Set New Password - Greenhouse Management</title>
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

        .password-requirements {
            background: #f0f4ff;
            border-left: 4px solid #667eea;
            padding: 15px;
            border-radius: 6px;
            margin-top: 20px;
            font-size: 13px;
            color: #555;
        }

        .password-requirements strong {
            display: block;
            color: #667eea;
            margin-bottom: 10px;
        }

        .password-requirements ul {
            margin: 0;
            padding-left: 20px;
        }

        .password-requirements li {
            margin: 6px 0;
        }

        .info-banner {
            background: #e3f2fd;
            border-left: 4px solid #2196F3;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 25px;
            font-size: 13px;
            color: #1565c0;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2><i class="ni ni-lock-thick me-2"></i>Set New Password</h2>
                <p>Create a strong password for your account</p>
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

                <div class="info-banner">
                    <i class="ni ni-check-bold me-2"></i>OTP verified successfully. Please set your new password.
                </div>

                <form method="POST" action="<?= route_to('auth.save_password') ?>" novalidate>
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label class="form-label">New Password</label>
                        <input 
                            type="password" 
                            name="password" 
                            class="form-control" 
                            placeholder="Enter new password"
                            required 
                            autofocus
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label">Confirm Password</label>
                        <input 
                            type="password" 
                            name="confirm_password" 
                            class="form-control" 
                            placeholder="Confirm new password"
                            required
                        >
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="ni ni-check-bold me-2"></i>Set Password
                    </button>
                </form>

                <div class="password-requirements">
                    <strong><i class="ni ni-shield-check me-2"></i>Password Requirements:</strong>
                    <ul>
                        <li><i class="ni ni-check-bold me-1"></i>Minimum 6 characters</li>
                        <li><i class="ni ni-check-bold me-1"></i>Use uppercase letters (A-Z)</li>
                        <li><i class="ni ni-check-bold me-1"></i>Use lowercase letters (a-z)</li>
                        <li><i class="ni ni-check-bold me-1"></i>Include numbers (0-9)</li>
                    </ul>
                </div>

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
