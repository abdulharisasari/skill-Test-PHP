<?php
class Brand_model extends MY_Model {
    protected $tableName = 'brands';
    protected $resultMode = 'object';
    public $primaryKey = 'id';    
    protected $selectFields = "a.*";
    protected $joinFields = array();

    public function get_all()
    {
        // Kalau MY_Model sudah menangani prefix alias 'a' pada table, pakai alias ini
        $this->db->select($this->selectFields);
        $this->db->from($this->tableName . ' a');
        
        // Kalau ada join, bisa ditambahkan di sini
        foreach ($this->joinFields as $join) {
            // contoh join: $this->db->join($join['table'], $join['on'], $join['type']);
        }

        $query = $this->db->get();
        
        if ($this->resultMode === 'object') {
            return $query->result(); // objek
        } else {
            return $query->result_array(); // array
        }
    }
}
