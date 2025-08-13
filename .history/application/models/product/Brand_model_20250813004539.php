<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Brand_model extends CI_Model
{
    protected $table = 'brands';

    public function getAll()
    {
        return $this->db->get($this->table)->result();
    }
}
