<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Brand extends MY_Controller {

  public function __construct() {
        parent::__construct();
        $this->load->model('Brand_model');
    }

    public function index() {
        $data['brands'] = $this->Brand_model->get_all_brands();  // Ambil data dari model
        $this->load->view('product/brand_view', $data);  // Kirim data ke view
    }
    public function read($type = 'json') {
        if ($type == 'json') {
            $data = $this->brand->read();
            echo json_encode($data);
        } else {
            // Bisa tambah untuk view list dll
        }
    }
}
