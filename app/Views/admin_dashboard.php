<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            padding-top: 70px;
        }

        .dashboard-card {
            border-radius: 14px;
            border: none;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
            transition: transform 0.2s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-4px);
        }

        .dashboard-icon {
            font-size: 2.8rem;
        }

        .count {
            font-size: 2.2rem;
            font-weight: 700;
        }

        .btn-dashboard {
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
        }
    </style>
</head>

<body>

<!-- TOP NAVBAR -->
<nav class="navbar navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold">⚙️ Admin Panel</span>
        <a href="<?= base_url('/logout') ?>" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container">

    <h2 class="fw-bold mb-4 text-center">📊 Admin Dashboard</h2>

    <!-- SUMMARY CARDS -->
    <div class="row g-4 mb-4">

      <!-- Income Categories -->
<div class="col-md-4">
    <div class="card dashboard-card text-center p-4">
        <div class="dashboard-icon text-success mb-2">💰</div>
        <div class="count text-success">
            <?= esc($incomeCategoryCount) ?>
        </div>
        <p class="text-muted mb-0">Income Categories</p>
    </div>
</div>

<!-- Expense Categories -->
<div class="col-md-4">
    <div class="card dashboard-card text-center p-4">
        <div class="dashboard-icon text-danger mb-2">💸</div>
        <div class="count text-danger">
            <?= esc($expenseCategoryCount) ?>
        </div>
        <p class="text-muted mb-0">Expense Categories</p>
    </div>
</div>

<!-- Modes of Payment -->
<div class="col-md-4">
    <div class="card dashboard-card text-center p-4">
        <div class="dashboard-icon text-primary mb-2">💳</div>
        <div class="count text-primary">
            <?= esc($mopCount) ?>
        </div>
        <p class="text-muted mb-0">Modes of Payment</p>
    </div>
</div>

    </div>

    <!-- ACTION BUTTONS -->
    <div class="row g-3 mb-5">

        <div class="col-md-4">
            <button class="btn btn-success w-100 btn-dashboard"
                    data-bs-toggle="modal"
                    data-bs-target="#incomeCategoryModal">
                ➕ Add Income Category
            </button>
        </div>

        <div class="col-md-4">
            <button class="btn btn-danger w-100 btn-dashboard"
                    data-bs-toggle="modal"
                    data-bs-target="#expenseCategoryModal">
                ➕ Add Expense Category
            </button>
        </div>

        <div class="col-md-4">
            <button class="btn btn-primary w-100 btn-dashboard"
                    data-bs-toggle="modal"
                    data-bs-target="#mopModal">
                ➕ Add Mode of Payment
            </button>
        </div>

    </div>
</div>

<!-- ================= INCOME CATEGORY MODAL ================= -->
<div class="modal fade" id="incomeCategoryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Add Income Category</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="incomeCategoryForm" action="<?= base_url('/add_income_category') ?>">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success w-100">Save</button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- ================= EXPENSE CATEGORY MODAL ================= -->
<div class="modal fade" id="expenseCategoryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Add Expense Category</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="expenseCategoryForm" action="<?= base_url('add_expense_category') ?>">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger w-100">Save</button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- ================= MODE OF PAYMENT MODAL ================= -->
<div class="modal fade" id="mopModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Add Mode of Payment</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="mopForm" action="<?= base_url('add_mop') ?>">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Mode Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary w-100">Save</button>
                </div>
            </form>

        </div>
    </div>
</div>
<div class="row">

    <!-- Income Categories -->
    <div class="col-md-4">
        <div class="card shadow mb-4">
            <div class="card-header bg-success text-white">
                Income Categories
            </div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Category Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($incomeCategories)): ?>
                            <?php foreach ($incomeCategories as $i => $cat): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= esc($cat['name']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="2" class="text-center text-muted">
                                    No income categories
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Expense Categories -->
    <div class="col-md-4">
        <div class="card shadow mb-4">
            <div class="card-header bg-danger text-white">
                Expense Categories
            </div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Category Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($expenseCategories)): ?>
                            <?php foreach ($expenseCategories as $i => $cat): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= esc($cat['name']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="2" class="text-center text-muted">
                                    No expense categories
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modes of Payment -->
    <div class="col-md-4">
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                Modes of Payment
            </div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Mode Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($modesOfPayment)): ?>
                            <?php foreach ($modesOfPayment as $i => $mop): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= esc($mop['name']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="2" class="text-center text-muted">
                                    No modes added
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).on('submit', '#incomeCategoryForm, #expenseCategoryForm, #mopForm', function(e) {
    e.preventDefault();

    let form = $(this);
    let url  = form.attr('action');
    let btn  = form.find('button[type=submit]');

    btn.prop('disabled', true).text('Saving...');

    $.ajax({
        url: url,
        type: 'POST',
        data: form.serialize(),
        dataType: 'json',
        success: function(res) {
            if (res.status === 'success') {
                alert(res.message);
                form[0].reset();

                let modal = bootstrap.Modal.getInstance(form.closest('.modal')[0]);
                modal.hide();
            } else {
                alert(res.message);
            }
        },
        error: function() {
            alert('Server error. Try again.');
        },
        complete: function() {
            btn.prop('disabled', false).text('Save');
        }
    });
});
</script>

</body>
</html>
