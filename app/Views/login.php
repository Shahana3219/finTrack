<?php
// session_start();
// $error = $_SESSION['login_error'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FinTrack | Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        /* Background */
        body {
            margin: 0;
            height: 100vh;
            overflow: hidden;
        }

        .bg-image {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url("https://images.unsplash.com/photo-1554224154-22dec7ec8818?q=80&w=1920")
                no-repeat center center;
            background-size: cover;
            filter: blur(12px) brightness(0.65);
            z-index: -1;
        }

        /* Centered larger login card */
        .login-card {
            width: 500px;    /* Increased width */
            max-width: 90%;
            border-radius: 20px;
            background: rgba(255,255,255,0.75);
            backdrop-filter: blur(12px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.30);
            animation: fadeIn 0.9s ease-in-out;
        }

        .form-control {
            border-radius: 10px;
        }

        .btn-login {
            border-radius: 10px;
            padding: 14px;
            font-size: 1.05rem;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(25px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>

<div class="bg-image"></div>

<div class="d-flex justify-content-center align-items-center vh-100">

    <div class="login-card p-5">   <!-- Increased padding -->
<h3 class="fw-bold text-black mb-3" style="letter-spacing:2;">
     WELCOME TO FINTRACK 
</h3>
        <h2 class="text-center fw-bold text-primary mb-3"> Login</h2>
        <p class="text-center text-secondary mb-4 fst-italic">
            “Time is the currency of business — invest it wisely.”
        </p>

        <?php if (session()->getFlashdata('error_login')): ?>
    <div class="alert alert-danger text-center fw-bold">
        <?= session()->getFlashdata('error_login'); ?>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('signup_success')): ?>
    <div class="alert alert-success text-center fw-bold">
        <?= session()->getFlashdata('signup_success'); ?>
    </div>
<?php endif; ?>

        <form action="<?= base_url('/save_login') ?>" method="POST">

            <div class="mb-4">
                <label class="form-label fw-semibold">Email / Username</label>
                <div class="input-group input-group-lg">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" class="form-control form-control-lg" name="username" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Password</label>
                <div class="input-group input-group-lg">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control form-control-lg" name="password" required>
                </div>
            </div>

            <button class="btn btn-primary w-100 btn-login mt-3">
                <i class="bi bi-box-arrow-in-right me-2"></i> Login
            </button>
            
<div class="text-center mt-3">
    <a href="<?= base_url('signup') ?>" class="text-decoration-none fw-semibold text-primary">
        Don't have an account? <span class="text-dark">Signup</span>
    </a>
</div>

        </form>

        <div class="text-center mt-4 text-dark small">
            © <?= date('Y') ?> FinTrack – Smart Finance & Expense Manager
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
