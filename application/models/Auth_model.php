<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Contoh fungsi cek login
    public function check_login($username, $password) {
        // Contoh query sederhana, sesuaikan dengan tabel user Anda
        $this->db->where('username', $username);
        $this->db->where('password', md5($password)); // contoh enkripsi sederhana
        $query = $this->db->get('users');

        if ($query->num_rows() == 1) {
            return $query->row();
        }
        return false;
    }
}
