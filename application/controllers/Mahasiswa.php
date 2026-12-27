<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('is_logged_in')) {
            redirect('login');
        }

        $this->load->model('Mahasiswa_model');
        $this->load->library('form_validation');
    }

    // HALAMAN UTAMA
    public function index()
    {
        $this->load->view('mahasiswa/index');
    }

    // READ DATA
    public function get_data()
    {
        $data = $this->Mahasiswa_model->get_all();

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['data' => $data]));
    }

    // AMBIL SATU DATA UNTUK EDIT
    public function get_by_id($id)
    {
        $mahasiswa = $this->Mahasiswa_model->get_by_id($id);

        if ($mahasiswa) {
            $this->response_json(true, 'Data ditemukan.', $mahasiswa);
        } else {
            $this->response_json(false, 'Data mahasiswa tidak ditemukan.');
        }
    }

    // CREATE
    public function create()
    {
        $this->aturan_validasi();

        if ($this->form_validation->run() == FALSE) {
            return $this->response_json(false, strip_tags(validation_errors()));
        }

        $data = [
            'nim'     => $this->input->post('nim', TRUE),
            'nama'    => $this->input->post('nama', TRUE),
            'jurusan' => $this->input->post('jurusan', TRUE),
            'email'   => $this->input->post('email', TRUE)
        ];

        $hasil = $this->Mahasiswa_model->insert($data);

        $this->response_json($hasil, $hasil ? 'Data berhasil ditambahkan.' : 'Gagal menambahkan data.');
    }

    // UPDATE
    public function update()
    {
        $id = $this->input->post('id');

        if (!$id || !is_numeric($id)) {
            return $this->response_json(false, 'ID tidak valid.');
        }

        $mahasiswa = $this->Mahasiswa_model->get_by_id($id);

        if (!$mahasiswa) {
            return $this->response_json(false, 'Data mahasiswa tidak ditemukan.');
        }

        $this->aturan_validasi();

        if ($this->form_validation->run() == FALSE) {
            return $this->response_json(false, strip_tags(validation_errors()));
        }

        $data = [
            'nim'     => $this->input->post('nim', TRUE),
            'nama'    => $this->input->post('nama', TRUE),
            'jurusan' => $this->input->post('jurusan', TRUE),
            'email'   => $this->input->post('email', TRUE)
        ];

        $hasil = $this->Mahasiswa_model->update($id, $data);

        $this->response_json($hasil, $hasil ? 'Data berhasil diperbarui.' : 'Gagal memperbarui data.');
    }

    // DELETE
    public function delete()
    {
        $id = $this->input->post('id');

        if (!$id || !is_numeric($id)) {
            return $this->response_json(false, 'ID tidak valid.');
        }

        $mahasiswa = $this->Mahasiswa_model->get_by_id($id);

        if (!$mahasiswa) {
            return $this->response_json(false, 'Data mahasiswa tidak ditemukan.');
        }

        $hasil = $this->Mahasiswa_model->delete($id);

        $this->response_json($hasil, $hasil ? 'Data berhasil dihapus.' : 'Gagal menghapus data.');
    }

    // ATURAN VALIDASI
    private function aturan_validasi()
    {
        $this->form_validation->set_rules('nim', 'NIM', 'required');
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('jurusan', 'Jurusan', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
    }

    // RESPONS JSON
    private function response_json($status, $pesan, $data = null)
    {
        $response = [
            'status' => $status,
            'pesan' => $pesan,
            'csrf_hash' => $this->security->get_csrf_hash()
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }
}