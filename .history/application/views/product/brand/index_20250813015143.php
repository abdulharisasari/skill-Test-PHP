<div class="row">
  <div class="col-lg-12">
    <div id="transaction_section"></div>
  </div>
</div>

<script>
  // Pastikan jQuery sudah diload sebelum script ini jalan

  var trigger = "reload_list";
  var trigger_create = "reload_list";
  var trigger_delete = "reload_list";

  $(document).ready(function() {
    <?php if ($this->session->userdata('employee_detail_view') && $this->session->userdata('employee_detail_id')): ?>
      $("#transaction_section").load("<?= site_url($directory . $name . '/detail/employee/' . $this->session->userdata('employee_detail_id')); ?>");
    <?php elseif ($this->session->userdata('employee_mutasi_view') && $this->session->userdata('employee_mutasi_id')): ?>
      $("#transaction_section").load("<?= site_url($directory . $name . '/detail/mutasi/' . $this->session->userdata('employee_mutasi_id')); ?>");
    <?php else: ?>
      $("#transaction_section").load("<?= site_url($directory . $name . '/read/list'); ?>");
    <?php endif; ?>
  });

  var myFuncs = {
    reload_list: function(a, b, c, d){
      $("#transaction_section").load("<?= site_url($directory . $name . '/read/list'); ?>");
      $('body').removeClass('modal-open');
      $('.modal-backdrop').remove();
      // location.reload();
    }
  };

  function create() {
    $("#transaction_section").load("<?= site_url($directory . $name . '/create/'); ?>");
  }

  function back() {
    $("#transaction_section").load("<?= site_url($directory . $name . '/read/list'); ?>");
  }

  function back_employee(id_province) {
    $("#transaction_section").load("<?= site_url($directory . $name . '/detail/employee/'); ?>" + id_province);
  }

  function mutasi(id_province) {
    $("#transaction_section").load("<?= site_url($directory . $name . '/detail/mutasi/'); ?>" + id_province);
  }

  function do_action_view(ele) {
    var e_row = $(ele).closest('tr');
    if (typeof $tabledata !== 'undefined') {
      var data = $tabledata.row(e_row).data();
      if (data && data.DT_RowId) {
        console.log(data.DT_RowId);
        $("#transaction_section").load("<?= site_url($directory . $name . '/detail/employee/'); ?>" + data.DT_RowId);
      } else {
        console.error('Data row or DT_RowId not found');
      }
    } else {
      console.error('$tabledata is not defined');
    }
  }
</script>
