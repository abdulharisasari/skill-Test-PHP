<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Brand_model extends CI_Model
{
    protected $table = 'brands';

    public function get_all()
    {
        return $this->db->get($this->table)->result_array();
    }
}
