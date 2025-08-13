<!DOCTYPE html>
<html>
<head>
    <title><?= $title ?? 'Brand'; ?></title>

    <!-- DataTables CSS via CDN -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <!-- Optional Bootstrap styling for DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

</head>
<body>
    <h1><?= $title ?? 'Brand'; ?></h1>
    <table id="brandTable" class="display" style="width:100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Brand Name</th>
                <th>SAP Name</th>
                <th>Principal ID</th>
                <th>Origin</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>

    <!-- jQuery via CDN -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    <!-- DataTables JS via CDN -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <!-- Optional Bootstrap integration JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
    $(document).ready(function() {
        fetch('<?= site_url("product/brand/read_json"); ?>')
            .then(response => response.json())
            .then(data => {
                const tbody = $('#brandTable tbody');
                tbody.empty();

                if (!Array.isArray(data)) {
                    console.error('Data bukan array:', data);
                    return;
                }

                data.forEach(item => {
                    const tr = $('<tr>');
                    tr.append(`<td>${item.id ?? ''}</td>`);
                    tr.append(`<td>${item.brand_name ?? ''}</td>`);
                    tr.append(`<td>${item.sap_name ?? ''}</td>`);
                    tr.append(`<td>${item.principal_id ?? ''}</td>`);
                    tr.append(`<td>${item.origin ?? ''}</td>`);
                    tr.append(`<td>${item.created_at ?? ''}</td>`);
                    tbody.append(tr);
                });

                // Init DataTables setelah data dimasukkan
                $('#brandTable').DataTable();
            })
            .catch(err => console.error('Fetch error:', err));
    });
    </script>
</body>
</html>
