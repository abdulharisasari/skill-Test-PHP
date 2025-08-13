<!DOCTYPE html>
<html>
<head>
    <title><?php echo $this->title ?? 'Brand'; ?></title>
    <?php if(!empty($styles)): ?>
        <?php foreach($styles as $style): ?>
            <link rel="stylesheet" href="<?php echo $style; ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>
    <h1><?php echo $this->title ?? 'Brand'; ?></h1>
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
            <script src="<?php echo $script; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>

    <script>
    document.addEventListener('DOMContentLoaded', function(){
        fetch('<?php echo site_url("product/brand/read/json"); ?>')
            .then(response => response.json())
            .then(data => {
                const tbody = document.querySelector('#brandTable tbody');
                tbody.innerHTML = '';
                data.forEach(item => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `<td>${item.id}</td><td>${item.brand_name ?? ''}</td>`;
                    tbody.appendChild(tr);
                });
            });
    });
    </script>
</body>
</html>
