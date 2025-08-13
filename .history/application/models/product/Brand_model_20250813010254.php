<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Brand_model extends CI_Model {

    public function get_all_brands() {
        return $this->db->get('brands')->result();  // Mengambil semua data dari tabel brands
    }
}
