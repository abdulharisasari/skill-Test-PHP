<?php 
$dirNameAction = ucfirst(trim($directory, '//')) . ucfirst($name) . ucfirst(($action == '' ? 'index' : $action));
$dir_name_action = trim($directory, '//') . '-' . $name . '-' .  ($action == '' ? 'index' : $action);
$timestamp = time();
?>
<link rel="stylesheet" href="<?php echo site_url('assets/selectize/css/selectize.bootstrap3.css'); ?>">
<link rel="stylesheet" href="<?php echo site_url('assets/selectize/css/selectize.css'); ?>">
<div class="card">
  <div class="card-body">
    <fieldset class="the-fieldset">
    <legend class="the-legend ">FILTER DATA</legend><br>
    <form method="post" enctype="multipart/form-data" id="searchform-<?php echo $dir_name_action; ?>-<?php echo $timestamp; ?>" action="<?php echo site_url($directory.$name."/export"); ?>">
      <div class="row">
        <div class="form-group col-md-3">
          <label for="name">Area</label>
          <select class="form-control" name="searcharea" id="id_area" placeholder="Area"></select>
        </div>
        <div class="form-group col-md-3">
          <label for="name">&nbsp;</label>
          <a class="form-control btn btn-primary" id="button-submit-search">
            <i class="fa fa-search"></i> Search
          </a>
        </div>
        <div class="form-group col-md-3">
          <label for="name">&nbsp;</label>
          <button type="submit" class="form-control btn btn-success" id="button-submit-excel">
              <i class="fa fa-file-excel"></i> Export Excel
          </button>
        </div>
      </div>
    </form>
    </fieldset>
  </div>
  <div class="card-body">
    <div id="customerList">
      <div class="row g-4 mb-3">
        <div class="col-sm-auto">
          <button type="button" class="btn btn-info" onclick="create()"><i class="ri-add-line align-bottom me-1"></i> Add</button>
        </div>
      </div>
    </div>
    <table id="table-<?php echo $name; ?>" class="table table-bordered nowrap table-striped align-middle" style="width:100%">
      <thead>
        <tr>
            <th class="text-center">ID</th>
            <th class="text-center">Name</th>
            <th class="text-center">SAP</th>
            <th class="text-center">principal</th>
            <th class="text-center">Origin</th>
            <th class="text-center">Created_at</th>
            <th class="text-center"></th>
        </tr>
    </thead>
    </table>
  </div>
</div>
<script src="<?php echo base_url('assets/selectize/js/selectize.min.js');?>"></script>
<script>
$(document).ready(function() {
  $("#table-<?php echo $name; ?> thead tr th" ).on( "click");
  $tabledata = $('#table-<?php echo $name; ?>').DataTable( {
    "processing": true,
    "serverSide": true, 
    "searching": false,  
    "order"     : [[ 0, 'asc' ]],
    "deferRender": true,
    "columnDefs": <?php echo json_encode($columnDefs); ?>,
    "ajax"      : {
      "url"   : "<?php echo site_url($directory.$name."/read/json_list"); ?>",
      "type"  : "POST",
      "data"  : function ( d ) {
        d.searchemployee = $('input[name="searchemployee"]').val();
        d.searchsite = $('select[name="searchsite"]').val();
        d.searchdepartment = $('select[name="searchdepartment"]']').val();
        d.searchoccupation = $('select[name="searchoccupation"]').val();
      },
      "dataSrc": function(json) {
        return json.data;
      }
    },
    "columns"   : <?php echo json_encode($columns); ?>,
    "scrollX"   : true,
    "scrollY"   : "70vh",
    "scrollCollapse": true,
    "paging"    : true,
    "lengthMenu": [[25, 50, 100, 1000], [25, 50, 100, 1000]],
    "drawCallback": function( settings ) {
      var api = this.api();
    }
  });
});
$('#button-submit-search').on('click', function(e) {	
  $tabledata.ajax.reload();
}); 
$('#id_area').selectize({
  valueField: 'id',labelField: 'name',searchField: 'name',dropdownParent: 'body',create: false,preload: true,
    onInitialize: function(callback) {
    var self = this;
    $.ajax({
      url: '<?php echo site_url('master/Site_area/read/json'); ?>',
      type: 'GET',
      dataType: 'json',
      error: function() {
        callback();
      },
      success: function(res) {
        self.addOption(res);
      }
    });
  }
});
</script>