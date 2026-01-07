<!DOCTYPE html>
<html>
<head>
    <title>File Upload</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>📁 File Upload</h4>
        </div>

        <div class="card-body">
            <form action="<?= base_url('save_file_upload') ?>" method="post" enctype="multipart/form-data">

                <div class="col-md-4">
    <label class="form-label">Type</label>
    <select class="form-select type-select" name="type" id="type">
    <option value="">Select Type</option>
    <option value="1">Income</option>
    <option value="0">Expense</option>
</select>

</div>
<div class="col-md-4">
    <label class="form-label">Category</label>
    <select class="form-select category-select" name="category" id="category">
        <option value="">Select Category</option>
    </select>
</div>
<div class="col-md-4">
    <label class="form-label">Voucher No</label>
<select name="voucher_no" id="voucher_no" class="form-select voucher-select" required>
    <option value="">Select Voucher</option>
</select>
</div>


 <div class="col-md-4">
        <label class="form-label">Upload File</label>
        <input 
            type="file" 
            name="upload_file" 
            class="form-control" 
            accept=".pdf,.jpg,.jpeg,.png"
            required
        >
    </div>          
              <button type="submit" class="btn btn-success">Save File</button>

            </form>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).on("change", ".type-select", function () {
    let typeId = $(this).val();

    $.ajax({
        url: "<?= base_url('get_categories') ?>",
        type: "POST",
        data: { type_id: typeId },
        dataType: "json",
        success: function (res) {
            let html = '<option value="">Select Category</option>';
            if (res && Array.isArray(res)) {
                res.forEach(cat => {
                    html += `<option value="${cat.id}">${cat.name}</option>`;
                });
                $('#category').html(html);
            } else {
                console.error("Invalid response format for categories.");
            }
        },
        error: function (err) {
            console.error("Error fetching categories: ", err);
        }
    });
});

$(document).on('change', '#category', function () {
    let type = $('#type').val();
    let category = $(this).val();

    if (!type || !category) {
        console.log('Missing type or category, not sending request.');
        return;
    }

    $.ajax({
        url: "<?= base_url('/get_vouchers') ?>",
        type: "POST",
        data: {
            type: type,
            category: category
        },
        dataType: "json",
        success: function (res) {
            console.log(res); // Log the response to check the voucher data
            let html = '<option value="">Select Voucher</option>';
            if (res && Array.isArray(res)) {
                res.forEach(v => {
                    html += `<option value="${v.voucher_no}">${v.voucher_no}</option>`;
                });
                $('#voucher_no').html(html);
            } else {
                console.error("Invalid response format for vouchers.");
            }
        },
        error: function (err) {
            console.error("Error fetching vouchers: ", err);
        }
    });
});


</script>

</body>
</html>
