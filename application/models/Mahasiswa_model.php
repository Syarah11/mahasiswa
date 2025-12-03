<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model {
    
    private $table = 'mahasiswa';

    public function getData() {
        return $this->db->get($this->table)->result();
    }

    public function getById($id) {
        return $this->db->get_where($this->table, array('id' => $id))->row();
    }

    public function insertData($data) {
        return $this->db->insert($this->table, $data);
    }

    public function updateData($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function deleteData($id) {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    public function countAll() {
        return $this->db->count_all($this->table);
    }
}