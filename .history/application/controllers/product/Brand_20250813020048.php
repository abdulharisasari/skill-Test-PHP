<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Brand extends MY_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model("Auth_model", "Auth");
        $this->title = 'Master Data ' . ucwords(str_replace('_', ' ', $this->name));
        $this->load->model("{$this->directory}{$this->name}_model", $this->name);
        $this->load->helper("master_helper");
    }
    
    public function index() {
        // Tambah CSS dan JS
        $this->add_style('libs/DataTables-1.10.12/DataTables-1.10.12/css/dataTables.bootstrap.min.css');
        $this->add_style('libs/DataTables-1.10.12/DataTables-1.10.12/css/responsive.bootstrap.min.css');
        $this->add_style('libs/DataTables-1.10.12/DataTables-1.10.12/css/buttons.dataTables.min.css');

        $this->add_script('dist/js/form-input.js');
        $this->add_script('libs/DataTables-1.10.12/DataTables-1.10.12/js/jquery.dataTables.min.js');
        $this->add_script('libs/DataTables-1.10.12/DataTables-1.10.12/js/dataTables.bootstrap.min.js');
        $this->add_script('libs/DataTables-1.10.12/DataTables-1.10.12/js/dataTables.responsive.min.js');
        $this->add_script('libs/DataTables-1.10.12/DataTables-1.10.12/js/dataTables.buttons.min.js');
        $this->add_script('plugins/serialize-object/jquery.serialize-object.min.js');

        // Set data yang diperlukan untuk view
        $model = $this->name;
        $this->set('primaryKey', $this->$model->primaryKey);

        // Render view
        $this->render('index');
    }

    public function read_json()
    {
        $brands = $this->Brand_model->get_all();

        // Debug data di log file application/logs/log-YYYY-MM-DD.php
        log_message('debug', 'Data brands: ' . print_r($brands, true));

        header('Content-Type: application/json');
        echo json_encode($brands);
    }


}
