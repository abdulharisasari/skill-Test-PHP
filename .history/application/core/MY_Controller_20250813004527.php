<?php
defined('BASEPATH') or exit('No direct script access allowed');

class My_Controller extends CI_Controller
{
    protected $data = [];
    protected $directory = 'product/';
    protected $name = 'Brand';

    public function __construct()
    {
        parent::__construct();
    }

    // Fungsi untuk set data ke view
    protected function set($key, $value)
    {
        $this->data[$key] = $value;
    }

    // Render view dengan template (simple)
    protected function render($view)
    {
        $this->load->view($this->directory . $this->name . '/' . $view, $this->data);
    }
}
