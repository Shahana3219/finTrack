<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Statement of Accounts | finTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
            padding-top: 70px;
        }
        
        .navbar-custom {
            background-color: #000 !important;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 999;
        }
        
        .mop-list a {
            text-decoration: none;
            color: #333;
        }
        .mop-list a:hover {
            background: #0d6efd;
            color: #fff;
        }
        .balance {
            font-weight: bold;
        }
        .mop-list a.active {
    background-color: #0d6efd;  /* Bootstrap dark */
    color: #fff;
    font-weight: 600;
}
.mop-list a:hover {
    background-color:#212529;
    color: #fff;
}


    </style>
</head>
<body>

<!-- ▬▬▬ TOP NAVBAR ▬▬▬ -->
<nav class="navbar navbar-expand-lg navbar-custom navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">💰 FinTrack</a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav ms-auto">
             <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/home') ?>">Dashboard</a>
                </li>
            <li class="nav-item"><a href="<?= base_url('/add_transaction_list') ?>" class="nav-link">Add Transaction</a></li>
            <li class="nav-item"><a href="<?= base_url('/income_list') ?>" class="nav-link">Income List</a></li>
            <li class="nav-item"><a href="<?= base_url('/expense_list') ?>" class="nav-link">Expense List</a></li>
            <li class="nav-item"><a href="<?= base_url('/soa') ?>" class="nav-link">Statement of Accounts</a></li>
            <li class="nav-item"><a href="<?= base_url('/logout') ?>" class="nav-link">Logout</a></li>
        </ul>
    </div>
  </div>
</nav>

<div class="container-fluid mt-4">
    <div class="row">

        <!-- LEFT : SOA TABLE -->
        <div class="col-md-9">
            <div class="card shadow">
               <div class="card-header bg-primary text-white text-center fw-bold fs-5">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
    <span class="fw-bold fs-5">📄 Statement of Accounts</span>

<a href="<?= base_url('soa_export_pdf/' . ($selected_mop ?? '')) ?>
?from_date=<?= $from_date ?>&to_date=<?= $to_date ?>&category=<?= $sel_category ?>"
class="btn btn-danger btn-sm">
📥 Export PDF
</a>



</div>

</div>


                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Category</th>
                                <th class="text-end">Debit</th>
                                <th class="text-end">Credit</th>
                                <th class="text-end">Balance</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $balance = 0;

                        if (!empty($transactions)) :
                            foreach ($transactions as $row) :

                                if ($row['type'] == 0) { // Expense
                                    $debit  = '';
                                    $credit = $row['amount'];
                                    $balance -= $row['amount'];
                                } else { // Income
                                    $debit  = $row['amount'];
                                    $credit = '';
                                    $balance += $row['amount'];
                                }
                        ?>
                            <tr>
                                <td><?= date('d-m-Y', strtotime($row['date'])) ?></td>
                                <td>
                                    <span class="badge <?= $row['type'] ? 'bg-success' : 'bg-danger' ?>">
                                        <?= $row['type'] ? 'Income' : 'Expense' ?>
                                    </span>
                                </td>
                                <td><?= esc($row['category']) ?></td>
                                <td class="text-end text-danger"><?= $debit ?></td>
                                <td class="text-end text-success"><?= $credit ?></td>
                                <td class="text-end balance"><?= $balance ?></td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    Select a Mode of Payment to view statement
                                </td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- RIGHT : MODE OF PAYMENT -->
        <div class="col-md-3">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    💳 Mode of Payment
                </div>
               <div class="list-group list-group-flush mop-list">
    <?php foreach ($mops as $mop): ?>
        <a href="<?= base_url('soa/' . $mop['id']) ?>"
           class="list-group-item list-group-item-action
           <?= (isset($selected_mop) && $selected_mop == $mop['id']) ? 'active' : '' ?>">
            <?= esc($mop['name']) ?>
        </a>
    <?php endforeach; ?>
</div>
<div class="card shadow mt-3">
    <div class="card-header bg-secondary text-white">
        🔍 Filter
    </div>

    <div class="card-body">
        <form method="get" action="<?= base_url('soa/' . ($selected_mop ?? '')) ?>">

            <div class="mb-2">
                <label class="form-label">From Date</label>
                <input type="date" name="from_date"
                       value="<?= esc($from_date ?? '') ?>"
                       class="form-control">
            </div>

            <div class="mb-2">
                <label class="form-label">To Date</label>
                <input type="date" name="to_date"
                       value="<?= esc($to_date ?? '') ?>"
                       class="form-control">
            </div>

            
            <div class="d-grid">
                <button class="btn btn-dark btn-sm">Apply Filter</button>
            </div>

        </form>
    </div>
</div>


            </div>
        </div>

    </div>
</div>

</body>
</html>
