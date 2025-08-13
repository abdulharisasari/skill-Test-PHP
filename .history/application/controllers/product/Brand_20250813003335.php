<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Brand extends My_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model("Auth_model", "Auth");
        $this->title = 'Master Data '.ucwords(str_replace('_', ' ', $this->name));
        $this->load->model("$this->directory{$this->name}_model", $this->name);
        $this->load->helper("master_helper");
    }
    
    public function index() {
        $this->add_style('libs/DataTables-1.10.12/DataTables-1.10.12/css/dataTables.bootstrap.min.css');
        $this->add_style('libs/DataTables-1.10.12/DataTables-1.10.12/css/responsive.bootstrap.min.css');
        $this->add_style('libs/DataTables-1.10.12/DataTables-1.10.12/css/buttons.dataTables.min.css');
        $this->add_script('dist/js/form-input.js');
        $this->add_script('libs/DataTables-1.10.12/DataTables-1.10.12/js/jquery.dataTables.min.js');
        $this->add_script('libs/DataTables-1.10.12/DataTables-1.10.12/js/dataTables.bootstrap.min.js');
        $this->add_script('libs/DataTables-1.10.12/DataTables-1.10.12/js/dataTables.responsive.min.js');
        $this->add_script('libs/DataTables-1.10.12/DataTables-1.10.12/js/dataTables.buttons.min.js');
        $this->add_script('plugins/serialize-object/jquery.serialize-object.min.js');
        $model = $this->name;
        $this->set('primaryKey', $this->$model->primaryKey);
        $this->render('index');
    }

    public function read($a = 'view', $p = '0') {
        $model = $this->name;
        if (is_ajax()) { 
            $columns = array(
                array( "name" => "id", "data" => "id"),
                array( "name" => "brand_name", "data" => "brand_name"),
                array( "name" => "sap_name", "data" => "sap_name"),
                array( "name" => "principal_id", "data" => "principal_id"),
                array( "name" => "origin", "data" => "origin"),
                array( "name" => "created_at", "data" => "created_at"),
                array( "name" => "action", "data" => array("_" => "action", "order" => false), "searchable" => false),
            );          
            $columnDefs = array(
                array( "targets" => array( 0 ), "orderable" => false),
            );
            
            if ($a == 'list') {
                $this->set('columns', $columns);
                $this->set('columnDefs', $columnDefs);
                $this->load->view($this->directory.ucwords($this->name)."/{$a}", $this->data);
                return;
            } else if ($a == 'json') {
                echo json_encode($this->$model->read($p));
                return;
            } else if ($a == 'array') {
                return $this->$model->read($p);
            } else if ($a == 'json_list') {
                $dtPost = $this->input->post();
                if (isset($dtPost)) {
                    $whereLike = array();
                    $heed = false;
                    if (!empty($dtPost['brand_name'])) {
                        $whereLike['a.brand_name'] = $dtPost['brand_name'];
                        $heed = true;
                    }
                    if (isset($whereLike)) {
                        $this->$model->set_variable('whereLike', $whereLike);
                    }
                }
                $array_data = array();
                $primaryKey = $this->$model->primaryKey;
                $return = $this->$model->dataTable_Penunjang('0', $columns, $columnDefs);
                
                if (count($return['data']) > 0) {                  
                    foreach ($return['data'] as $i => $r) {         
                        $r->DT_RowId = $r->id;
                        $r->action = '<ul class="table-button"></ul>';
                        array_push($array_data, $r);
                    }
                }
                $return['data'] = $array_data;
                echo json_encode($return);
                return;
            }       
        }
        redirect($this->directory.$this->name);
    }

    // Contoh create handler (POST)
    public function create($id = null) {
        if ($this->input->method() === 'post') {
            $postData = $this->input->post();
            $model = $this->name;

            if ($id) {
                // Update
                $res = $this->$model->update($id, $postData);
            } else {
                // Insert
                $res = $this->$model->create($postData);
            }
            echo json_encode(['success' => true, 'id' => $res]);
            return;
        }
        // Load view create form
        $this->render('create');
    }
}
