<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FinTrack | Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- ChartJS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background: url("<?= base_url('public/images/bg_finance.jpg') ?>") no-repeat center center fixed;
            background-size: cover;
            backdrop-filter: blur(6px);
            padding-top: 70px;
        }

        .navbar-custom {
            background-color: #000 !important;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 999;
        }

        .chart-box {
            background: #cfe7ff;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }
        .small-chart 
        {
        width: 420px;
        margin: auto;
        padding: 15px;
        background: rgba(255,255,255,0.9);
        border-radius: 12px;
         }

    .small-chart canvas 
    {
        width: 400px !important;
        height: 400px !important;
    }


    </style>
</head>

<body>

<?php if (session()->getFlashdata('login_success')): ?>
<div class="alert alert-success text-center fw-bold mt-3 mx-4">
    ✅ <?= session()->getFlashdata('login_success'); ?>
</div>
<?php endif; ?>

<!-- ▬▬▬ TOP NAVBAR ▬▬▬ -->
<nav class="navbar navbar-expand-lg navbar-custom navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">💰 FinTrack</a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a href="<?= base_url('/add_transaction_list') ?>" class="nav-link">Add Transaction</a></li>
            <li class="nav-item"><a href="<?= base_url('/income_list') ?>" class="nav-link">Income List</a></li>
            <li class="nav-item"><a href="<?= base_url('/expense_list') ?>" class="nav-link">Expense List</a></li>
       <li class="nav-item">
    <a href="<?= base_url('/soa') ?>" class="nav-link">
        Statement of Accounts
    </a>
</li>


            <li class="nav-item"><a href="<?= base_url('/logout') ?>" class="nav-link">Logout</a></li>
            <li class="nav-item"><a href="<?= base_url('/file_upload') ?>" class="nav-link">File Upload</a></li>
        </ul>
    </div>
  </div>
</nav>

<!-- ▬▬▬ MAIN CONTENT ▬▬▬ -->
<div class="container mt-4">

    <!-- ▬▬▬ TOP TOTALS ROW ▬▬▬ -->
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card bg-success text-white shadow">
                <div class="card-body">
                    <h6>Total Income</h6>
                    <h2>₹ <?= number_format($income, 2) ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card bg-danger text-white shadow">
                <div class="card-body">
                    <h6>Total Expense</h6>
                    <h2>₹ <?= number_format($expense, 2) ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- ▬▬▬ PIE CHART + TOP LISTS ROW ▬▬▬ -->
    <div class="row">

        <!-- PIE CHART -->
        <div class="col-md-6 mb-4">
            <div class="chart-box text-center small-chart">
                <h4 class="fw-bold mb-3">📊 Income vs Expense</h4>
                <canvas id="finchart"></canvas>
            </div>
        </div>

        <!-- TOP LISTS -->
        <div class="col-md-6">

            <!-- TOP 5 INCOME -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white fw-bold">Top 5 Income</div>
                <ul class="list-group list-group-flush">
                    <?php foreach ($top_income as $i): ?>
                        <li class="list-group-item d-flex justify-content-between">
    <span><?= $i->category ?></span>
    <strong class="text-success">₹ <?= number_format($i->total, 2) ?></strong>
</li>

                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- TOP 5 EXPENSE -->
<div class="card">
    <div class="card-header bg-danger text-white fw-bold">
        Top 5 Expense Categories
    </div>
    <ul class="list-group list-group-flush">
        <?php foreach ($top_expense as $e): ?>
            <li class="list-group-item d-flex justify-content-between">
                <span><?= $e->category ?></span>
                <strong class="text-danger">₹ <?= number_format($e->total, 2) ?></strong>
            </li>
        <?php endforeach; ?>
    </ul>
</div>


<!-- ▬▬▬ FOOTER ▬▬▬ -->
<div class="text-center bg-dark text-white py-2 mt-3">
    <small>© <?= date('Y') ?> FinTrack — Smart Finance Manager</small>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
var ctx = document.getElementById('finchart').getContext('2d');
var income = <?= $income ?>;
var expense = <?= $expense ?>;

new Chart(ctx, {
    type: 'pie',
    data: {
        labels: ['Income', 'Expense'],
        datasets: [{
            data: [income, expense],
            backgroundColor: ['#28a745', '#dc3545'],
            hoverOffset: 6
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});
</script>

</body>
</html>
