<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Brand extends MY_Controller {
       public function __construct()
    {
        parent::__construct();
        $this->load->model('Brand_model');
    }

    // Method untuk menampilkan halaman view
    public function index()
    {
        $data['title'] = 'Master Data Brand';
        $data['styles'] = [
            // bisa tambahkan css external di sini, contoh bootstrap (opsional)
            // base_url('assets/css/bootstrap.min.css')
        ];
        $data['scripts'] = [
            base_url('assets/js/jquery.min.js'),
        ];

        $this->load->view('product/brand_view', $data);
    }

    // Endpoint JSON untuk fetch data brand
    public function read_json()
    {
        $brands = $this->Brand_model->get_all();

        header('Content-Type: application/json');
        echo json_encode($brands);
    }

}
