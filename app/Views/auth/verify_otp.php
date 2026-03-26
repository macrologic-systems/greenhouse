<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Verify OTP - Greenhouse Management</title>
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
        }

        .otp-input-group {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 20px;
        }

        .otp-input {
            width: 60px;
            height: 60px;
            font-size: 28px;
            text-align: center;
            border: 2px solid #ddd;
            border-radius: 10px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .otp-input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            outline: none;
        }

        .otp-info {
            background: #f0f4ff;
            border-left: 4px solid #667eea;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 25px;
            font-size: 13px;
            color: #555;
        }

        .otp-phone {
            font-weight: 600;
            color: #667eea;
        }

        .btn-login {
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

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
        }

        .resend-otp {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #666;
        }

        .resend-otp a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .resend-otp a:hover {
            text-decoration: underline;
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

        .timer {
            text-align: center;
            font-size: 13px;
            color: #dc3545;
            margin-top: 15px;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2><i class="ni ni-shield-check me-2"></i>Verify OTP</h2>
                <p>Enter the 4-digit code sent to your phone</p>
            </div>
            <div class="login-body">
                <?php if (session()->has('error')): ?>
                    <div class="alert alert-danger">
                        <?= session('error') ?>
                    </div>
                <?php endif; ?>

                <?php if (session()->has('success')): ?>
                    <div class="alert alert-success">
                        <?= session('success') ?>
                    </div>
                <?php endif; ?>

                <div class="otp-info">
                    <strong>Code sent to:</strong><br>
                    <span class="otp-phone"><?= isset($phone) ? $phone : 'your phone' ?></span><br>
                    <small>If you didn't receive the code, check your SMS messages.</small>
                </div>

                <form method="POST" action="<?= route_to('auth.check_otp') ?>">
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label class="form-label">Enter OTP Code</label>
                        <input type="text" name="otp" class="form-control" placeholder="Enter 4-digit code" 
                               maxlength="4" inputmode="numeric" pattern="\d{4}" required autofocus>
                    </div>

                    <button type="submit" class="btn-login">
                        <i class="ni ni-check-bold me-2"></i>Verify OTP
                    </button>
                </form>

                <div class="resend-otp">
                    Didn't receive the code?
                    <a href="<?= route_to('auth.forgot_password') ?>">Try again</a>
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
