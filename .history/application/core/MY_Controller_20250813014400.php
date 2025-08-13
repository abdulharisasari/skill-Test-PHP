<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class My_Controller extends CI_Controller {

    protected $directory = 'product/';
    protected $name = 'brand';
    protected $data = [];

    public function __construct() {
        parent::__construct();
        // Bisa load helper, library umum di sini kalau perlu
        $this->load->helper(['url', 'form']);
    }

    // Fungsi untuk menambah style CSS
    public function add_style($style_path) {
        if (!isset($this->data['styles'])) {
            $this->data['styles'] = [];
        }
        $this->data['styles'][] = base_url($style_path);
    }

    // Fungsi untuk menambah script JS
    public function add_script($script_path) {
        if (!isset($this->data['scripts'])) {
            $this->data['scripts'] = [];
        }
        $this->data['scripts'][] = base_url($script_path);
    }

    // Simpan data untuk dikirim ke view
    public function set($key, $value) {
        $this->data[$key] = $value;
    }

    // Render view dengan data yang sudah diset
    public function render($view_name) {
        // Pastikan $directory dan $name sudah benar
        $view_path = $this->directory . ucwords($this->name) . '/' . $view_name;
        $this->load->view($view_path, $this->data);
    }
}
