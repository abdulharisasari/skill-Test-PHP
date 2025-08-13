<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Model extends CI_Model {
    protected $tableName = '';
    public $primaryKey = 'id';
    protected $resultMode = 'object';
    protected $selectFields = '*';

    public function __construct() {
        parent::__construct();
    }

    public function read($param = null) {
        $this->db->select($this->selectFields);
        $this->db->from($this->tableName);
        $query = $this->db->get();

        if ($this->resultMode === 'array') {
            return $query->result_array();
        } else {
            return $query->result();
        }
    }

    public function create($data) {
        $this->db->insert($this->tableName, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        $this->db->where($this->primaryKey, $id);
        return $this->db->update($this->tableName, $data);
    }

    public function delete($id) {
        $this->db->where($this->primaryKey, $id);
        return $this->db->delete($this->tableName);
    }
}
