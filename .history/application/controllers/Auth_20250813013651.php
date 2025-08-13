<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url'); 
        $this->load->model('Auth_model', 'Auth');
    }

    public function login() {
        if ($this->input->post()) {
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            $user = $this->Auth->check_login($username, $password);

            if ($user) {
                $this->session->set_userdata('user_id', $user->id);
                redirect(base_url().'product/brand');

            } else {
                $data['error'] = 'Username atau password salah!';
                $this->load->view('login', $data);
            }
        } else {
            $this->load->view('login');
        }
    }
}
