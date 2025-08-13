<!DOCTYPE html>
<html>
<head>
    <title><?= $title ?? 'Brand'; ?></title>
    <?php if (!empty($styles)): ?>
        <?php foreach ($styles as $style): ?>
            <link rel="stylesheet" href="<?= $style ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>
    <h1><?= $title ?? 'Brand'; ?></h1>
    <table id="brandTable" border="1" cellpadding="5" cellspacing="0">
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

    <?php if (!empty($scripts)): ?>
        <?php foreach ($scripts as $script): ?>
            <script src="<?= $script ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>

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
            })
            .catch(err => console.error('Fetch error:', err));
    });
    </script>
</body>
</html>
