<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model
{
    // READ
    public function get_all()
    {
        return $this->db->get('mahasiswa')->result();
    }

    // AMBIL DATA BERDASARKAN ID
    public function get_by_id($id)
    {
        return $this->db->get_where('mahasiswa', ['id' => $id])->row();
    }

    // CREATE
    public function insert($data)
    {
        return $this->db->insert('mahasiswa', $data);
    }

    // UPDATE
    public function update($id, $data)
    {
        return $this->db
                    ->where('id', $id)
                    ->update('mahasiswa', $data);
    }

    // DELETE
    public function delete($id)
    {
        return $this->db->delete('mahasiswa', ['id' => $id]);
    }
}