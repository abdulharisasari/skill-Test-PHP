public function get_all()
{
    $this->db->select($this->selectFields);
    $this->db->from($this->tableName . ' a');

    // kalau ada join bisa diproses dari $this->joinFields (tapi kosong sekarang)

    $query = $this->db->get();

    if ($this->resultMode === 'object') {
        return $query->result();
    } else {
        return $query->result_array();
    }
}
