<?php
$dirNameAction = ucfirst(trim($directory, '//')) . ucfirst($name) . ucfirst(($action == '' ? 'index' : $action));
$dir_name_action = trim($directory, '//') . '-' . $name . '-' .  ($action == '' ? 'index' : $action);
$controller = $name;
$btn_submit = 'Simpan';
$btn_submit_class = 'btn-primary';
$btn_reset = 'Reset';
$btn_reset_class = 'btn-default';
$title_legend = '&nbsp;TAMBAH DATA&nbsp;';
$where = array( 'whereFields' => array('a.flag_active' => 1) );
if (isset($rows) && count($rows) > 0):
    $btn_submit = 'Perbarui';
    $btn_submit_class = 'btn-warning';
    $btn_reset = 'Batal';
    $btn_reset_class = 'btn-danger';
    $title_legend = '&nbsp;EDIT DATA&nbsp;';
    foreach ($rows as $f => $v) $fieldsList[$f] = $v; 
endif;
if ($fieldsList[$primaryKey] == '') $fieldsList[$primaryKey] = null;
foreach ($fieldsList as $f => $v) $$f = $v; 
?>
<link rel="stylesheet" href="<?php echo site_url('assets/selectize/css/selectize.bootstrap3.css'); ?>">
<link rel="stylesheet" href="<?php echo site_url('assets/selectize/css/selectize.css'); ?>">
<div class="card">
  <div class="card-header">
    <h4 class="card-title mb-0"><?php echo $title_legend; ?></h4>
  </div>
  <div class="row">
        <div class="col-lg-12">
            <div class="card-body">
                <div id="customerList">
                    <form class="form-horizontal" method="post" id="form-create-<?php echo $controller; ?>" role="form" action="<?php echo site_url($directory."$controller/create/".$$primaryKey) ?>">
                        <div class="col-lg-8"><br>
                            <?php if ( isset($rows) && count($rows) > 0 && $$primaryKey != 0 ): ?>
                                <input type="hidden" name="<?php echo $primaryKey; ?>" value="<?php echo $$primaryKey; ?>" />
                            <?php endif; ?>  
                             <div class="row">
                            <div class="form-group form-group-sm">
                                <label class="col-sm-4 control-label">nama</label>
                                <div class="col-sm-8">
                                    <input class="form-control" name="nama" id="nama" placeholder="tulis nama"></input>
                                </div>
                            </div>
                            <div class="form-group form-group-sm" style="margin-top:15px;">
                                <label class="col-lg-4 control-label"></label>
                                <div class="col-lg-8">
                                    <button type="button" onClick="do_clear_filter('form-create-<?php echo $controller; ?>');" class="btn btn-sm <?php echo $btn_reset_class; ?>">
                                        <i class="fa fa-close"></i> <?php echo $btn_reset; ?>
                                    </button>
                                    <button type="submit" class="btn btn-sm <?php echo $btn_submit_class; ?>" id="button-submit">
                                        <i class="fa fa-save"></i> <?php echo $btn_submit; ?>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form> 
                </div>
            </div>
        </div>
    </div>
</div>
<script src="<?php echo base_url('assets/selectize/js/selectize.min.js');?>"></script>
<script>

$(function() {
    $('#site_name_id').selectize({
            valueField: 'id',labelField: 'name',searchField: 'name',dropdownParent: 'body',create: false,preload: true,
            
            render: {
                    item: function(item, escape) {
                    return '<div>' +
                        (item.id ? '<span class="name">' + escape(item.name) + '</span>' : '') +
                    '</div>';
                    },
                    option: function(item, escape) {
                    return '<div class="col-xs-12" style="border-top :1px solid #ccc; padding: 0px !important">' +
                            '<div class="col-xs-10" style="border-left :1px solid #ddd; padding: 0px;">' + 
                                '<div class="col-xs-12" style="padding-left: 4px;">' + 
                                    '<p style="margin-bottom: 2px !important;"><strong>' + escape(item.name) + '</strong></p>' + 
                                '</div>' +
                                //'<div class="col-xs-12">' + '<small>' + escape(item.ket_mst_icd10) + '</small>' + '</div>' + 
                            '</div>' +
                        '</div>';
                    },
                },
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

    // create 
    $('#form-create-<?php echo $controller; ?>').on('submit', function(e) {
        fInput.submit_data($(this).attr('id'), trigger_create);
        e.preventDefault(); 
    });

    $(':reset').on('click', function() {
        waitingDialog.show();
        $("#create_section").load("<?php echo site_url($directory."$controller/create") ?>", function() {
            waitingDialog.hide();
        });
    });
    
});
</script>