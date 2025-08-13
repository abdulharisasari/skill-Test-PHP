<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Brand extends My_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model("product/Brand_model", "Brand");
    }

    public function index()
    {
        $this->set('title', 'Master Data Brand');
        $this->set('brands', $this->Brand->getAll());
        $this->render('index');
    }
}
