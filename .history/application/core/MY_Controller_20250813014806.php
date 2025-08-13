<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {
    protected $data = [];
    protected $styles = [];
    protected $scripts = [];
    protected $directory = 'product/';
    protected $name = 'brand';

    public function __construct() {
        parent::__construct();
        $this->load->helper(['url', 'form']);
        // Bisa load library, helper lain umum di sini
    }

    protected function add_style($style_path) {
        $this->styles[] = base_url($style_path);
    }

    protected function add_script($script_path) {
        $this->scripts[] = base_url($script_path);
    }

    protected function set($key, $value) {
        $this->data[$key] = $value;
    }

    protected function render($view, $return = false) {
    $this->data['styles'] = $this->styles;
    $this->data['scripts'] = $this->scripts;

    // Tambahkan nama controller (capitalize) di path view
    $view_path = $this->directory . ucwords($this->name) . '/' . $view;
    

    if ($return) {
        return $this->load->view($view_path, $this->data, true);
    } else {
        $this->load->view($view_path, $this->data);
    }
}

}
