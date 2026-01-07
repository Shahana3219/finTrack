<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>File Uploads List</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">📁 Uploaded Files</h5>
        </div>

        <div class="card-body">

            <?php if (!empty($files)) : ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Bill No</th>
                                <th>File Name</th>
                                <th>Status</th>
                                <th>Uploaded Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; foreach ($files as $row) : ?>
                                <tr>
                                    <td><?= $i++; ?></td>
                                    <td><?= esc($row['bill_no']); ?></td>
                                    <td>
                                        <a href="<?= base_url('uploads/files/'.$row['file_name']); ?>" 
                                           target="_blank">
                                            <?= esc($row['file_name']); ?>
                                        </a>
                                    </td>
                                    <td>
                                        <?php if ($row['status'] == 'Approved') : ?>
                                            <span class="badge bg-success">Approved</span>
                                        <?php elseif ($row['status'] == 'Rejected') : ?>
                                            <span class="badge bg-danger">Rejected</span>
                                        <?php else : ?>
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= date('d-m-Y', strtotime($row['created_at'])); ?></td>
                          <td>
    <button
        class="btn btn-sm btn-primary edit-btn"
        data-id="<?= $row['id']; ?>"
        data-bill="<?= esc($row['bill_no']); ?>"
        data-status="<?= esc($row['status']); ?>">
        Edit
    </button>

    <button
        class="btn btn-sm btn-danger delete-btn ms-1"
        data-id="<?= $row['id']; ?>">
        Delete
    </button>
</td>


</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else : ?>
                <div class="alert alert-info text-center">
                    No files uploaded yet.
                </div>
            <?php endif; ?>

        </div>
    </div>

</div>
<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Edit File</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
<form method="post"
      action="<?= base_url('edit_file_upload/' . $row['id']); ?>">



                <?= csrf_field(); ?>

                <div class="modal-body">

                    <input type="hidden" name="id" id="edit_id">

                    <div class="mb-3">
                        <label class="form-label">Bill No</label>
                        <input type="text" class="form-control"
                               name="bill_no" id="edit_bill_no" required>
                    </div>

                  

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-success" type="submit">Update</button>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                Are you sure you want to delete this file?
                <br>
                <small class="text-muted">This action cannot be undone.</small>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a href="#" id="confirmDeleteBtn" class="btn btn-danger">
                    Yes, Delete
                </a>
            </div>

        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function () {

    $('.delete-btn').on('click', function () {

        let fileId = $(this).data('id');
        let deleteUrl = "<?= base_url('delete_file'); ?>/" + fileId;

        $('#confirmDeleteBtn').attr('href', deleteUrl);
        $('#deleteModal').modal('show');
    });
// Edit
    $('.edit-btn').on('click', function () {
        $('#edit_id').val($(this).data('id'));
        $('#edit_bill_no').val($(this).data('bill'));
        

        $('#editModal').modal('show');
    });

});
</script>

</body>
</html>
