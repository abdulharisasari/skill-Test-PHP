<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Brand_model extends CI_Model
{
    public $primaryKey = 'id';

    public function get_all()
    {
        return $this->db->get('brands')->result_array();
    }
}
