<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Brand extends MY_Controller
{
    protected $modelAlias = 'brand';  // alias model yang kita pakai

    public function __construct()
    {
        parent::__construct();

        // Load model dengan alias 'brand'
        $this->load->model("{$this->directory}{$this->name}_model", $this->modelAlias);

        $this->load->model("Auth_model", "Auth");
        $this->load->helper("master_helper");

        $this->title = 'Master Data ' . ucwords(str_replace('_', ' ', $this->name));
    }

    public function index()
    {
        // Tambah CSS dan JS (sesuaikan path kalau perlu)
        $this->add_style('libs/DataTables-1.10.12/DataTables-1.10.12/css/dataTables.bootstrap.min.css');
        $this->add_style('libs/DataTables-1.10.12/DataTables-1.10.12/css/responsive.bootstrap.min.css');
        $this->add_style('libs/DataTables-1.10.12/DataTables-1.10.12/css/buttons.dataTables.min.css');

        $this->add_script('dist/js/form-input.js');
        $this->add_script('libs/DataTables-1.10.12/DataTables-1.10.12/js/jquery.dataTables.min.js');
        $this->add_script('libs/DataTables-1.10.12/DataTables-1.10.12/js/dataTables.bootstrap.min.js');
        $this->add_script('libs/DataTables-1.10.12/DataTables-1.10.12/js/dataTables.responsive.min.js');
        $this->add_script('libs/DataTables-1.10.12/DataTables-1.10.12/js/dataTables.buttons.min.js');
        $this->add_script('plugins/serialize-object/jquery.serialize-object.min.js');

        // Ambil primaryKey dari model alias 'brand'
        $this->set('primaryKey', $this->{$this->modelAlias}->primaryKey);

        // Render view
        $this->render('index');
    }

    public function read_json()
    {
        $brands = $this->{$this->modelAlias}->get_all();

        header('Content-Type: application/json');
        echo json_encode($brands);
    }

    // Contoh method lain yang akses properti atau method model
    public function some_method()
    {
        echo $this->{$this->modelAlias}->primaryKey;
    }
    public function get($id)
    {
        $brand = $this->{$this->modelAlias}->get($id);
        echo json_encode($brand);
    }

    public function create()
    {
        $this->form_validation->set_rules('brand_name', 'Brand Name', 'required');
        $this->form_validation->set_rules('sap_name', 'SAP Name', 'required');

        if ($this->form_validation->run() === FALSE) {
            echo json_encode(['status' => false, 'message' => validation_errors()]);
            return;
        }

        $data = [
            'brand_name' => $this->input->post('brand_name'),
            'sap_name' => $this->input->post('sap_name'),
            'principal_id' => $this->input->post('principal_id'),
            'origin' => $this->input->post('origin'),
            'created_at' => date('Y-m-d H:i:s')
        ];

        var_dump($data); // cek data apakah terisi benar
        exit;

        $insert = $this->{$this->modelAlias}->insert($data);
        echo json_encode(['status' => $insert, 'message' => $insert ? 'Brand created' : 'Create failed']);
    }


    public function update($id)
    {
        $this->form_validation->set_rules('brand_name', 'Brand Name', 'required');
        $this->form_validation->set_rules('sap_name', 'SAP Name', 'required');

        if ($this->form_validation->run() === FALSE) {
            echo json_encode(['status' => false, 'message' => validation_errors()]);
            return;
        }

        $data = [
            'brand_name' => $this->input->post('brand_name'),
            'sap_name' => $this->input->post('sap_name'),
            'principal_id' => $this->input->post('principal_id'),
            'origin' => $this->input->post('origin'),
        ];

        $update = $this->{$this->modelAlias}->update($id, $data);
        echo json_encode(['status' => $update, 'message' => $update ? 'Brand updated' : 'Update failed']);
    }

    public function delete($id)
    {
        $delete = $this->{$this->modelAlias}->delete($id);
        echo json_encode(['status' => $delete, 'message' => $delete ? 'Brand deleted' : 'Delete failed']);
    }

}
