<!DOCTYPE html>
<html>
<head>
    <title><?= $title ?? 'Brand Management'; ?></title>

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" />

    <!-- Bootstrap CSS (Optional) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="p-3">
    <h1><?= $title ?? 'Brand Management'; ?></h1>

    <button id="btnAdd" class="btn btn-primary mb-3">Add Brand</button>

    <table id="brandTable" class="table table-striped" style="width:100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Brand Name</th>
                <th>SAP Name</th>
                <th>Principal ID</th>
                <th>Origin</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>

    <!-- Modal Form -->
    <div class="modal fade" id="brandModal" tabindex="-1" aria-labelledby="brandModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <form id="brandForm">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="brandModalLabel">Add Brand</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <input type="hidden" id="brandId" name="brandId" value="">
              <div class="mb-3">
                <label for="brand_name" class="form-label">Brand Name</label>
                <input type="text" class="form-control" id="brand_name" name="brand_name" required>
              </div>
              <div class="mb-3">
                <label for="sap_name" class="form-label">SAP Name</label>
                <input type="text" class="form-control" id="sap_name" name="sap_name" required>
              </div>
              <div class="mb-3">
                <label for="principal_id" class="form-label">Principal ID</label>
                <input type="number" class="form-control" id="principal_id" name="principal_id">
              </div>
              <div class="mb-3">
                <label for="origin" class="form-label">Origin</label>
                <input type="text" class="form-control" id="origin" name="origin">
              </div>
            </div>
            <div class="modal-footer">
              <button type="submit" id="saveBtn" class="btn btn-primary">Save</button>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- jQuery and Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
    $(document).ready(function() {
        var table = $('#brandTable').DataTable({
            ajax: {
                url: '<?= site_url("product/brand/read_json"); ?>',
                dataSrc: ''
            },
            columns: [
                { data: 'id' },
                { data: 'brand_name' },
                { data: 'sap_name' },
                { data: 'principal_id' },
                { data: 'origin' },
                { data: 'created_at' },
                {
                    data: null,
                    render: function(data, type, row) {
                        return `
                        <button class="btn btn-sm btn-warning btn-edit" data-id="${row.id}">Edit</button>
                        <button class="btn btn-sm btn-danger btn-delete" data-id="${row.id}">Delete</button>
                        `;
                    },
                    orderable: false
                }
            ]
        });

        // Add new brand button click
        $('#btnAdd').click(function() {
            $('#brandForm')[0].reset();
            $('#brandId').val('');
            $('#brandModalLabel').text('Add Brand');
            $('#brandModal').modal('show');
        });

        // Submit form: create or update
        $('#brandForm').submit(function(e) {
            e.preventDefault();

            let id = $('#brandId').val();
            let url = id ? '<?= site_url("product/brand/update/"); ?>' + id : '<?= site_url("product/brand/create"); ?>';

            $.ajax({
                url: url,
                method: 'POST',
                data: $('#brandForm').serialize(),
                dataType: 'json',
                success: function(res) {
                    if(res.status){
                        $('#brandModal').modal('hide');
                        table.ajax.reload(null, false);
                        alert(res.message);
                    } else {
                        alert('Error: ' + res.message);
                    }
                },
                error: function() {
                    alert('Error in AJAX request.');
                }
            });
        });

        // Edit button click
        $('#brandTable tbody').on('click', '.btn-edit', function() {
            var id = $(this).data('id');

            $.ajax({
                url: '<?= site_url("product/brand/get/"); ?>' + id,
                method: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#brandId').val(data.id);
                    $('#brand_name').val(data.brand_name);
                    $('#sap_name').val(data.sap_name);
                    $('#principal_id').val(data.principal_id);
                    $('#origin').val(data.origin);
                    $('#brandModalLabel').text('Edit Brand');
                    $('#brandModal').modal('show');
                }
            });
        });

        // Delete button click
        $('#brandTable tbody').on('click', '.btn-delete', function() {
            if (!confirm('Are you sure to delete this brand?')) return;

            var id = $(this).data('id');

            $.ajax({
                url: '<?= site_url("product/brand/delete/"); ?>' + id,
                method: 'POST',
                dataType: 'json',
                success: function(res) {
                    if(res.status){
                        table.ajax.reload(null, false);
                        alert(res.message);
                    } else {
                        alert('Delete failed');
                    }
                }
            });
        });
    });
    </script>
</body>
</html>
