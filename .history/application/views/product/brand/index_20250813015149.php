<div class="row">
  <div class="col-lg-12">
    <div id="transaction_section"></div>
  </div>
</div>
<script>
var trigger = "reload_list";
var trigger_create = 'reload_list';
var trigger_delete = 'reload_list';
$(document).ready(function() {
  <?php if ($this->session->userdata('employee_detail_view') && $this->session->userdata('employee_detail_id')){ ?>
    $("#transaction_section").load("<?php echo site_url($directory."$name/detail/employee/".$this->session->userdata('employee_detail_id'));?>", function () {});
  <?php } else if ($this->session->userdata('employee_mutasi_view') && $this->session->userdata('employee_mutasi_id')){ ?>
    $("#transaction_section").load("<?php echo site_url($directory."$name/detail/mutasi/".$this->session->userdata('employee_mutasi_id'));?>", function () {});
  <?php } else { ?>
		$("#transaction_section").load("<?php echo site_url($directory."$name/read/list") ?>", function () {});
  <?php } ?>
});
var myFuncs = {
  reload_list: function(a, b, c, d){
    $("#transaction_section").load("<?php echo site_url($directory."$name/read/list") ?>", function () {});
    $('body').removeClass('modal-open');
    $('.modal-backdrop').remove();
    // location.reload();
  }
};

function create () {
	$("#transaction_section").load("<?php echo site_url($directory."$name/create/");?>", function () {});
}
function back () {
	$("#transaction_section").load("<?php echo site_url($directory."$name/read/list") ?>", function () {});
}
function back_employee (id_province) {
	$("#transaction_section").load("<?php echo site_url($directory."$name/detail/employee/") ?>"+id_province, function () {});
}
function mutasi (id_province) {
	$("#transaction_section").load("<?php echo site_url($directory."$name/detail/mutasi/") ?>"+id_province, function () {});
}
function do_action_view ( ele ) {
  e_row = $(ele).parents('tr');
	var data = $tabledata.row( e_row ).data();	
  console.log(data.DT_RowId);
	$("#transaction_section").load("<?php echo site_url($directory."$name/detail/employee/");?>"+data.DT_RowId, function () {});
}
</script>
```