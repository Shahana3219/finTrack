<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaction</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
        }

        html, body {
            height: 100%;
        }

        body {
            background: url("https://images.unsplash.com/photo-1554224154-22dec7ec8818?q=80&w=1920") no-repeat center center fixed;
            background-size: cover;
            padding-top: 60px;
            display: flex;
            flex-direction: column;
        }

        .navbar-custom {
            background-color: #000 !important;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1030;
        }

        .navbar-custom .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
            color: #fff !important;
            letter-spacing: 1px;
        }

        .navbar-custom .nav-link {
            color: #fff !important;
            margin-left: 20px;
            transition: all 0.3s ease;
            position: relative;
        }

        .navbar-custom .nav-link:hover {
            color: #4CAF50 !important;
            transform: translateY(-2px);
        }

        .navbar-custom .nav-link.active {
            color: #4CAF50 !important;
            font-weight: 600;
        }

        .navbar-toggler {
            border-color: #fff !important;
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255, 255, 255, 0.55)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        .content-wrapper {
            flex: 1;
            padding: 30px 0;
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            max-width: 600px;
        }

        h2 {
            color: #333;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .form-label {
            font-weight: 600;
            color: #333;
        }

        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #ddd;
            padding: 10px 12px;
        }

        .form-control:focus, .form-select:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 0 0.2rem rgba(76, 175, 80, 0.25);
        }

        .btn-primary {
            background-color: #4CAF50;
            border: none;
            font-weight: 600;
            padding: 10px 25px;
            border-radius: 8px;
            width: 100%;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #45a049;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(76, 175, 80, 0.3);
        }

        .alert {
            border-radius: 8px;
            border: none;
            margin-bottom: 20px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }

        .footer {
            background-color: #000;
            color: white;
            padding: 8px 0;
            text-align: center;
            margin-top: auto;
            width: 100%;
        }

        .footer small {
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body>

    <!-- Black Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url('/dashboard') ?>">💰 FinTrack</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('/home') ?>">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('/add_transaction_list') ?>">Add Transaction</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('/income_list') ?>">Income List</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('/expense_list') ?>">Expense List</a>
                    </li>
                      <li class="nav-item">
    <a href="<?= base_url('/soa') ?>" class="nav-link">
        Statement of Accounts
    </a>
</li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('/logout') ?>">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="content-wrapper">
        <div class="container">
            <h2 class="text-center">✏️ Edit Transaction</h2>

            <!-- Flash Message -->
            <?php if (session()->getFlashdata('edited-success')): ?>
                <div class="alert alert-success" role="alert">
                    <strong>Success!</strong> <?= session()->getFlashdata('edited-success') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('save_edit_transaction') ?>" method="post">
                <input type="hidden" name="type" value="<?= $transaction['type'] ?>">

                <input type="hidden" name="id" value="<?= $transaction['id'] ?>">
                    <!-- Add Hidden Field for Current File Name -->
    <input type="hidden" name="current_file_name" value="<?= $file['file_name'] ?? '' ?>">
                <div class="mb-3">
                    <label for="date" class="form-label">Date</label>
                    <input type="date" class="form-control" id="date" name="date" value="<?= date('Y-m-d', strtotime($transaction['date'])) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="category" class="form-label">Category</label>
                    <select class="form-select" id="category" name="category" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id'] ?>" <?= $category['id'] == $transaction['category'] ? 'selected' : '' ?>>
                                <?= $category['name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="amount" class="form-label">Amount (₹)</label>
                    <input type="number" class="form-control" id="amount" name="amount" value="<?= $transaction['amount'] ?>" step="0.01" required>
                </div>

                <div class="mb-3">
                    <label for="mode_of_payment" class="form-label">Mode of Payment</label>
                    <select class="form-select" id="mode_of_payment" name="mode" required>
                        <option value="">Select Mode</option>
                        <?php foreach ($modes as $mode): ?>
                            <option value="<?= $mode['id'] ?>" <?= $mode['id'] == $transaction['mode'] ? 'selected' : '' ?>>
                                <?= $mode['name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="remarks" class="form-label">Remarks</label>
                    <input type="text" class="form-control" id="remarks" name="remarks" placeholder="Enter remarks (optional)" value="<?= $transaction['remarks'] ?>">
              
                <button type="submit" class="btn btn-primary">💾 Update Transaction</button>
               <button type="button" onclick="history.back()" class="btn btn-secondary ms-2">↩️ Back</button>

            </form>
        </div>
    </div>

    <!-- ▬▬▬▬▬▬▬ FOOTER ▬▬▬▬▬▬▬ -->
    <div class="footer">
        <small>© <?= date('Y') ?> FinTrack — Smart Finance Manager</small>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>