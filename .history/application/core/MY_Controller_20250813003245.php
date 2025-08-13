<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {
    protected $data = [];
    protected $directory = 'product/'; // bisa kamu sesuaikan sesuai folder controller
    protected $name = 'brand'; // controller name lowercase
    
    public function __construct() {
        parent::__construct();
        // Load helper umum
        $this->load->helper(['url', 'form', 'master_helper']);
        // Session check contoh (auth bisa dikembangkan)
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }

    // Tambah style CSS (simulate)
    public function add_style($style_path) {
        if (!isset($this->data['styles'])) $this->data['styles'] = [];
        $this->data['styles'][] = base_url("assets/".$style_path);
    }

    // Tambah script JS (simulate)
    public function add_script($script_path) {
        if (!isset($this->data['scripts'])) $this->data['scripts'][] = base_url("assets/".$script_path);
    }

    // Set data ke view
    public function set($key, $val) {
        $this->data[$key] = $val;
    }

    // Render view dengan template sederhana
    public function render($view) {
        // Bisa kamu kembangkan sesuai template yang kamu punya
        $this->load->view('header', $this->data);
        $this->load->view($this->directory.ucfirst($this->name)."/".$view, $this->data);
        $this->load->view('footer', $this->data);
    }
}
