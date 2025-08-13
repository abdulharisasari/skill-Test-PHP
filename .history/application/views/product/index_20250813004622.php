<!DOCTYPE html>
<html>

<head>
    <title><?php echo $title; ?></title>
</head>

<body>
    <h1><?php echo $title; ?></h1>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Brand Name</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($brands)) : ?>
                <?php foreach ($brands as $brand): ?>
                    <tr>
                        <td><?php echo $brand->id; ?></td>
                        <td><?php echo $brand->brand_name; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="2">Data kosong</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>

</html>