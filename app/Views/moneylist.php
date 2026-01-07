<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $type ?> Transactions List</title>
   <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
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

        .btn-warning {
            background-color: #ffc107;
            border: none;
            color: #000;
            font-weight: 600;
        }

        .btn-warning:hover {
            background-color: #ffb300;
            color: #000;
        }

        .btn-danger {
            background-color: #dc3545;
            border: none;
            font-weight: 600;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .btn-info {
            background-color: #17a2b8;
            border: none;
            font-weight: 600;
        }

        .btn-info:hover {
            background-color: #138496;
        }

        .text-center {
            color: #333 !important;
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

<!-- ▬▬▬▬▬▬▬ HEADER (Top Navigation) ▬▬▬▬▬▬▬ -->
<!-- Black Top Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container-fluid">
        <?php if (session()->getFlashdata('edited-success')) : ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session()->getFlashdata('edited-success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('deleted-success')) : ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= session()->getFlashdata('deleted-success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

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
<form method="post"  class="container mt-4 p-4 bg-white rounded">

    <div class="row mb-3">

        <div class="col-md-3">
            <label>From Date</label>
            <input type="date" name="from_date" class="form-control"
                value="<?= $from_date ?? '' ?>">
        </div>

        <div class="col-md-3">
            <label>To Date</label>
            <input type="date" name="to_date" class="form-control"
                value="<?= $to_date ?? '' ?>">
        </div>

        <div class="col-md-3">
            <label>Category</label>
            <select class="form-control" name="category">
                <option value="">All</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>"
                        <?= ($category_id == $cat['id']) ? 'selected' : '' ?>>
                        <?= $cat['name'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-3 mt-4">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
        </div>

    </div>

</form>

<!-- ▬▬▬▬▬▬▬ END HEADER ▬▬▬▬▬▬▬ -->

<div class="content-wrapper">
    <div class="container">
        <h2 class="text-center"><?= $type ?> Transactions List</h2>

        <!-- ▬▬▬▬▬▬▬ TRANSACTION TABLE ▬▬▬▬▬▬▬ -->
        <table class="table table-bordered table-striped mt-4">
            <thead>
                <tr>
                    <th>Serial No</th>
                    <th>Date</th>
                    <th>Category</th>
                    <th>Amount</th>
                    <th>Mode of Payment</th>
                    <th>Remarks</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($transactions)): ?>
                    <?php $serial_no = 1; ?>
                    <?php foreach ($transactions as $transaction): ?>
                        <tr>
                            <td><?= $serial_no++ ?></td>
                            <td><?= date('d - M - Y', strtotime($transaction['date'])) ?></td>
                            <td><?= !empty($transaction['category']) ? $transaction['category'] : 'Unknown' ?></td>
                            <td class="text-end"><strong> <?= number_format($transaction['amount'], 2) ?></strong></td>
                            <td><?= isset($transaction['mop']) && $transaction['mop'] != "" ? $transaction['mop'] : "Unknown" ?></td>
                            <td><?= !empty($transaction['remarks']) ? $transaction['remarks'] : 'No remarks' ?></td>
                            <td>
                                <a href="<?= base_url('edit_transactionlist/'.$transaction['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                                <button class="btn btn-danger btn-sm dlt-btn"  data-id="<?= $transaction['id'] ?> ">Delete</button>
                                <a href="<?= base_url('transaction_view/'.$transaction['id']) ?>" class="btn btn-info btn-sm">View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">No <?= $type ?> transactions found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="<?= base_url('delete_transaction') ?>" method="post" id="deleteForm">
           
            <p>Are you sure you want to delete this transaction?</p>
             <input type="hidden" name="id" id="deleteTransactionId">
            <input type="hidden" name="type" id="deleteTransactionType">
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">Delete</button>
            </div>
                </form>
                </div>
    </div>
  </div>
<!-- ▬▬▬▬▬▬▬ FOOTER ▬▬▬▬▬▬▬ -->
<div class="footer">
    <small>© <?= date('Y') ?> FinTrack — Smart Finance Manager</small>
</div>
<script>
    $(document).on('click', '.dlt-btn', function() {
        let id = $(this).data('id');
        let type = $(this).data('type');
        $('#deleteTransactionId').val(id);
        $('#deleteTransactionType').val(type);
        $('#deleteModal').modal('show');
        deleteModal.show();
    });
    </script>
    <!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>