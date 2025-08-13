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
    <div class="row">
        <div class="col-lg-12">
            <div id="transaction_section"></div>
        </div>
    </div>

    <!-- Judul dan Tabel di luar tag <script> -->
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
    var trigger = "reload_list";
    var trigger_create = 'reload_list';
    var trigger_delete = 'reload_list';

    $(document).ready(function() {
        <?php if ($this->session->userdata('employee_detail_view') && $this->session->userdata('employee_detail_id')){ ?>
            $("#transaction_section").load("<?php echo site_url($directory."$name/detail/employee/".$this->session->userdata('employee_detail_id')); ?>");
        <?php } else if ($this->session->userdata('employee_mutasi_view') && $this->session->userdata('employee_mutasi_id')){ ?>
            $("#transaction_section").load("<?php echo site_url($directory."$name/detail/mutasi/".$this->session->userdata('employee_mutasi_id')); ?>");
        <?php } else { ?>
            $("#transaction_section").load("<?php echo site_url($directory."$name/read/list") ?>");
        <?php } ?>
    });

    var myFuncs = {
        reload_list: function(a, b, c, d){
            $("#transaction_section").load("<?php echo site_url($directory."$name/read/list") ?>");
            $('body').removeClass('modal-open');
            $('.modal-backdrop').remove();
            // location.reload();
        }
    };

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
