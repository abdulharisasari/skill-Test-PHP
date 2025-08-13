<!DOCTYPE html>
<html>
<head>
    <title>Master Data Brand</title>
</head>
<body>
    <h1>Master Data Brand</h1>
    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Brand Name</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($brands)) : ?>
                <?php foreach ($brands as $brand) : ?>
                    <tr>
                        <td><?php echo $brand->id; ?></td>
                        <td><?php echo $brand->brand_name; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="2">Data tidak ditemukan</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
