<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Brand extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->name = 'brand';
        $this->directory = 'product/';
        $this->title = 'Master Data Brand';
        $this->load->model("product/Brand_model", "brand");
    }

    public function index() {
        $this->add_style('assets/datatables/datatables.min.css');
        $this->add_script('assets/datatables/datatables.min.js');

        $this->set('primaryKey', $this->brand->primaryKey);
        $this->render('Brand/index');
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
