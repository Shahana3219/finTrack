<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Money Entry (jQuery Version)</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- jQuery -->
   <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
        }

        body {
            background: url('https://images.unsplash.com/photo-1554224154-22dec7ec8818?q=80&w=1920')
                no-repeat center center fixed;
            background-size: cover;
            padding-top: 60px;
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
            transition: 0.3s;
        }

        .navbar-custom .nav-link:hover {
            color: #4CAF50 !important;
        }

        .glass-box {
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 4px 25px rgba(0,0,0,0.3);
        }

        .container-center {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            overflow-y: auto;
            padding: 40px 0;
        }

        .form-block {
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            background: rgba(255,255,255,0.1);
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
                    <a class="nav-link" href="<?= base_url('/income_list') ?>">Income List</a>
                </li>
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


<div class="container container-center">
    <div class="col-md-8 col-lg-7">

        <div class="glass-box">

            <h3 class="text-center mb-4 text-light">
                💰 Transactions Entry 
            </h3>

            <!-- Add Button -->
            <div class="text-end mb-3">
                <button id="addForm" type="button" class="btn btn-success btn-sm">
                    ➕ Add Entry
                </button>
            </div>

            <form id="mainForm" action="<?= base_url('save_transaction') ?>" method="post" class="text-light">

                <!-- FORM BLOCK TEMPLATE -->
                <div class="form-block">

                    <div class="text-end mb-2 removeBtn d-none">
                        <button type="button" class="btn btn-danger btn-sm remove-entry">− Remove</button>
                    </div>

                    <div class="row g-3">

                        <div class="col-md-3">
                            <label class="form-label">Date</label>
                            <input type="date" class="form-control" name="date[]">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Voucher No</label>
                            <input type="text" class="form-control" name="voucher_no[]" placeholder="Voucher No">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Type</label>
                            <select class="form-select form-select-lg type-select" name="type[]" >
                                <option value="">Select Type</option>
                                <option value="1">Income</option>
                                <option value="0">Expense</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Category</label>
                            <select class="form-select form-select-lg category-select" name="category[]">
                                <option value="">Select Category</option>
                               
                            </select>
                        </div>

                    </div>

                    <div class="row g-3 mt-2">

                        <div class="col-md-4">
                            <label class="form-label">Amount (₹)</label>
                            <input type="number" class="form-control" name="amount[]" placeholder="Amount">
                        </div>

                     <div class="col-md-4">
    <label for="mode_of_payment" class="form-label">Mode of Payment</label>
    <select class="form-select mode_of_payment" name="mode[]">
        <option value="">Select Mode</option>
        <?php foreach ($modes as $mode): ?>
            <option value="<?= $mode['id'] ?>">
                <?= $mode['name'] ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>

                        <div class="col-md-4">
                            <label class="form-label">Remarks</label>
                            <input type="text" class="form-control" name="remarks[]" placeholder="Remarks">
                        </div>

                    </div>

                </div> <!-- END FORM BLOCK -->

                <button class="btn btn-primary w-100 mt-2 rounded-3">Save All Entries</button>

            </form>

        </div>

    </div>
</div>

<!-- jQuery Add/Remove Script -->
<script>
$(document).ready(function () {

    // Add New Form Block
    $("#addForm").click(function () {
        let clone = $(".form-block").first().clone();  // Clone the first form block

        clone.find("input").val("");  // Clear all input fields in the cloned form
        clone.find("select").prop("selectedIndex", 0);  // Reset all select dropdowns to their default value

        clone.find(".removeBtn").removeClass("d-none");  // Show the 'Remove' button for the new form

        clone.insertBefore($("button.btn-primary"));  // Insert the cloned form before the "Save All Entries" button
    });

    // Remove Form Block
    $(document).on("click", ".remove-entry", function () {
        $(this).closest(".form-block").remove();  // Remove the form block that the "Remove" button is clicked in
    });

});


</script>
<script>
$(document).on("change", ".type-select", function () {
    let typeId = $(this).val();
    let categoryDropdown = $(this).closest('.row').find('.category-select');
    let modeDropdown = $(this).closest('.row').find('.mode_of_payment');

    // Empty and show loading text for both dropdowns
    categoryDropdown.html('<option>Loading...</option>');
    modeDropdown.html('<option>Loading...</option>');

    // Fetch categories based on type
    $.ajax({
        url: "<?=base_url('/get_categories')?>",
        type: "POST",
        data: { type_id: typeId },
        dataType: "json",
        success: function (response) {
            categoryDropdown.empty().append('<option value="">Select Category</option>');
            response.forEach(cat => {
                categoryDropdown.append(
                    `<option value="${cat.id}">${cat.name}</option>`
                );
            });
        }
    });

    // Fetch payment modes based on type
    $.ajax({
        url: "<?=base_url('/get_modes')?>",
        type: "POST",
        data: { type_id: typeId },
        dataType: "json",
        success: function (response) {
            modeDropdown.empty().append('<option value="">Select Mode</option>');
            response.forEach(( index,mode) => {
                modeDropdown.append(
                    `<option value="${mode.id}">${mode.name}</option>`
                );
            });
        }
    });
});

</script>

</body>
</html>
