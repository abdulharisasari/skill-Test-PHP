<!DOCTYPE html>
<html>
<head>
    <title><?= $this->title ?? 'Brand'; ?></title>
    <?php if(!empty($styles)): ?>
        <?php foreach($styles as $style): ?>
            <link rel="stylesheet" href="<?= $style ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>
    <div class="row">
        <div class="col-lg-12">
            <div id="transaction_section"></div>
        </div>
    </div>

    <h1><?= $this->title ?? 'Brand'; ?></h1>
    <table id="brandTable" border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Brand Name</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>

    <?php if(!empty($scripts)): ?>
        <?php foreach($scripts as $script): ?>
            <script src="<?= $script ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>

    <script>
    $(document).ready(function() {
        <?php if ($this->session->userdata('employee_detail_view') && $this->session->userdata('employee_detail_id')): ?>
            $("#transaction_section").load("<?= site_url($directory . $name . '/detail/employee/' . $this->session->userdata('employee_detail_id')); ?>");
        <?php elseif ($this->session->userdata('employee_mutasi_view') && $this->session->userdata('employee_mutasi_id')): ?>
            $("#transaction_section").load("<?= site_url($directory . $name . '/detail/mutasi/' . $this->session->userdata('employee_mutasi_id')); ?>");
        <?php else: ?>
            $("#transaction_section").load("<?= site_url($directory . $name . '/read/list'); ?>");
        <?php endif; ?>

        // Load brand data ke tabel
        fetch('<?= site_url("product/brand/read/json"); ?>')
            .then(response => response.json())
            .then(data => {
                const tbody = $('#brandTable tbody');
                tbody.empty();

                // Jika data berbentuk { data: [...] }, sesuaikan:
                // let brands = data.data || data;

                let brands = data;

                if (!Array.isArray(brands)) {
                    console.error('Data bukan array:', brands);
                    return;
                }

                brands.forEach(item => {
                    const tr = $('<tr>');
                    tr.append(`<td>${item.id}</td>`);
                    tr.append(`<td>${item.brand_name ?? ''}</td>`);
                    tbody.append(tr);
                });
            })
            .catch(err => console.error('Fetch error:', err));
    });
    </script>
</body>
</html>
