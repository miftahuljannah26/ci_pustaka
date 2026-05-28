<?php
class Ebook_model extends CI_Model {

    private $table = 'ebooks';

    public function count_all() {
        return $this->db->count_all($this->table);
    }

    public function count_rows_all() {
        return $this->count_all();
    }

    public function get_all($limit, $offset) {
        return $this->db->get($this->table, $limit, $offset)->result();
    }

    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }

    public function get($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function get_by_id($id) {
        return $this->get($id); // 
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function delete($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }
}