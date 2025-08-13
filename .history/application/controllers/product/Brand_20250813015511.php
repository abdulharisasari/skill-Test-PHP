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

    // Fungsi read contoh untuk ajax
    public function read()
    {
    // Load model Brand jika belum dipanggil di __construct()
    $this->load->model('Brand_model');

    // Ambil data semua brand dari model
    $brands = $this->Brand_model->get_all();

    // Set header response jadi JSON
    header('Content-Type: application/json');

    // Kirim data JSON ke client
    echo json_encode($brands);
    }

}
