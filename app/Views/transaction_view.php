<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Details</title>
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
            max-width: 900px;
        }

        h2 {
            color: #333;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .table {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
        }

        .table thead {
            background-color: #000;
            color: white;
        }

        .table thead th {
            border: none;
            font-weight: 600;
            padding: 15px;
        }

        .table tbody td {
            padding: 12px 15px;
            border-color: #ddd;
        }

        .table tbody tr:hover {
            background-color: #f8f9fa;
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

        .text-center {
            color: #333 !important;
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
                        <a href="<?= base_url('/soa') ?>" class="nav-link">Statement of Accounts</a>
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
            <h2 class="text-center">📋 Transaction Details</h2>

            <!-- Flash Message -->
            <?php if (session()->getFlashdata('edited-success')): ?>
                <div class="alert alert-success" role="alert">
                    <strong>Success!</strong> <?= session()->getFlashdata('edited-success') ?>
                </div>
            <?php endif; ?>

            <!-- Transaction Table -->
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Voucher No</th>
                        <th>Category</th>
                        <th>Amount </th>
                        <th>Mode of Payment</th>
                        <th>Remarks</th>
                        <th>Attached File</th>  <!-- Added new column for file -->
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong><?= $transaction['id'] ?></strong></td>
                        <td><?= date('d - M - Y', strtotime($transaction['date'])) ?></td>
                        <td><?= $transaction['voucher_no'] ?></td>
                        <td>
                            <?php 
                                $category_name = '';
                                foreach ($categories as $category) {
                                    if ($category['id'] == $transaction['category']) {
                                        $category_name = $category['name'];
                                        break;
                                    }
                                }
                                echo $category_name;
                            ?>
                        </td>
                        <td class="text-end"><strong>₹ <?= number_format($transaction['amount'], 2) ?></strong></td>
                        <td>
                            <?php
                                $mode_name = '';
                                foreach ($modes as $mode) {
                                    if ($mode['id'] == $transaction['mode']) {
                                        $mode_name = $mode['name'];
                                        break;
                                    }
                                }
                                echo $mode_name;
                            ?>
                        </td>
                        <td><?= !empty($transaction['remarks']) ? $transaction['remarks'] : 'No remarks' ?></td>

                        <!-- File Column -->
                        <td>
                            <?php if (!empty($file)): ?>
                                <a href="<?= base_url('uploads/files/'.$file['file_name']); ?>" target="_blank">View File</a>
                            <?php else: ?>
                                No file attached
                            <?php endif; ?>
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- Action Buttons -->
            <div class="row mt-4">
                <div class="col-md-6">
                    <a href="<?= base_url('edit_transactionlist/'.$transaction['id']) ?>" class="btn btn-warning w-100">
                        ✏️ Edit Transaction
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="<?= base_url('income_list') ?>" class="btn btn-secondary w-100">
                        ← Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- ▬▬▬▬▬▬▬ FOOTER ▬▬▬▬▬▬▬ -->
    <div class="footer">
        <small>© <?= date('Y') ?> FinTrack — Smart Finance Manager</small>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
