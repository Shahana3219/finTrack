<?php
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FinTrack | Signup</title>

    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f4f4;
            background: url("https://images.unsplash.com/photo-1554224154-22dec7ec8818?q=80&w=1920")
                no-repeat center center;
             background-size: cover;
            background-position: center;
            min-height: 100vh;
            overflow-y: auto;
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

        .register-container {
            max-width: 550px;
            margin: 80px auto;
            padding: 35px;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.15);
        }

        .btn-custom {
            width: 100%;
            background: linear-gradient(45deg, #6a11cb, #2575fc);
            color: white;
            font-weight: bold;
            border: none;
            transition: 0.3s;
            border-radius: 8px;
            padding: 12px;
        }

        .btn-custom:hover {
            background: linear-gradient(45deg, #2575fc, #6a11cb);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .register-heading {
            text-align: center;
            font-size: 1.7em;
            margin-bottom: 30px;
            font-weight: bold;
            color: #333;
        }

        .form-control {
            border-radius: 8px;
        }

        .note {
            text-align: center;
            margin-top: 20px;
        }

        .note a {
            color: #2575fc;
            font-weight: bold;
        }

        .note a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="register-container">

        <h2 class="register-heading">Create Your FinTrack Account</h2>

        <?php if (!empty($_SESSION['signup_error'])): ?>
            <div class="alert alert-danger text-center"><?= $_SESSION['signup_error']; ?></div>
        <?php endif; ?>

        <?php if (!empty($_SESSION['signup_success'])): ?>
            <div class="alert alert-success text-center"><?= $_SESSION['signup_success']; ?></div>
        <?php endif; ?>

        <!-- Registration Form -->
        <form action="<?= base_url('/save_signup') ?>" method="POST">

            <!-- Name -->
            <div class="form-group">
                <label><strong>Full Name</strong></label>
                <input type="text" class="form-control" name="full_name" placeholder="Enter your full name" required>
            </div>

            <!-- Username -->
            <div class="form-group">
                <label><strong>Username</strong></label>
                <input type="text" class="form-control" name="username" placeholder="Choose a username" required>
            </div>

            <!-- Email -->
            <div class="form-group">
                <label><strong>Email Address</strong></label>
                <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
            </div>

            <!-- Phone -->
            <div class="form-group">
                <label><strong>Phone Number</strong></label>
                <input type="text" class="form-control" name="phone" placeholder="Enter your phone number" required>
            </div>

            <!-- Gender -->
            <div class="form-group">
                <label><strong>Gender</strong></label>
                <select class="form-control" name="gender" required>
                    <option value="" disabled selected>Select Gender</option>
                    <option>Male</option>
                    <option>Female</option>
                    <option>Other</option>
                </select>
            </div>

            <!-- Password -->
            <div class="form-group">
                <label><strong>Password</strong></label>
                <input type="password" class="form-control" id="password" name="password"
                       placeholder="Enter your password" required>
            </div>

            <!-- Confirm Password -->
            <div class="form-group">
                <label><strong>Confirm Password</strong></label>
                <input type="password" class="form-control" id="repassword" name="repassword"
                       placeholder="Confirm your password" required>
                <small id="passwordError" style="color: red; display: none;">Passwords do not match!</small>
            </div>

            <!-- Register Button -->
            <button type="submit" class="btn btn-custom" id="submitButton">Create Account</button>

        </form>

        <div class="note">
            <p>Already have an account?  
                <a href="<?= base_url('/') ?>">Login here</a>
            </p>
        </div>

    </div>


    <!-- JS VALIDATION -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

    <script>
        $(document).ready(function () {

            $('#password, #repassword').on('input', function () {

                let p = $('#password').val();
                let r = $('#repassword').val();

                if (p === r) {
                    $('#passwordError').hide();
                    $('#submitButton').prop('disabled', false);
                } else {
                    $('#passwordError').show();
                    $('#submitButton').prop('disabled', true);
                }
            });

        });
    </script>

</body>
</html>
