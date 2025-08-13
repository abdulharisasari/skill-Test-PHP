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

    // Read data, parameter bisa fleksibel
    public function read($param = null) {
        $this->db->select($this->selectFields)->from($this->tableName . ' a');

        if (is_array($param)) {
            if (isset($param['where'])) {
                $this->db->where($param['where']);
            }
            if (isset($param['limit'])) {
                $this->db->limit($param['limit']);
            }
        } else if (is_numeric($param)) {
            $this->db->where($this->primaryKey, $param);
        }

        $query = $this->db->get();
        if ($this->resultMode == 'object') {
            return $query->result();
        } else {
            return $query->result_array();
        }
    }

    // Insert data
    public function create($data) {
        $this->db->insert($this->tableName, $data);
        return $this->db->insert_id();
    }

    // Update data
    public function update($id, $data) {
        $this->db->where($this->primaryKey, $id);
        return $this->db->update($this->tableName, $data);
    }

    // Delete data (soft delete bisa dikembangkan)
    public function delete($id) {
        $this->db->where($this->primaryKey, $id);
        return $this->db->delete($this->tableName);
    }

    // Untuk DataTable server side processing, implementasi sederhana
    public function dataTable_Penunjang($param = null, $columns = [], $columnDefs = []) {
        // Contoh query simpel - bisa dikembangkan sesuai kebutuhan
        $this->db->select($this->selectFields)->from($this->tableName . ' a');
        $query = $this->db->get();
        $data = $query->result();

        // Struktur response minimal untuk DataTables
        return [
            "draw" => intval($param),
            "recordsTotal" => count($data),
            "recordsFiltered" => count($data),
            "data" => $data
        ];
    }
}
