<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Mahasiswa_model');
        $this->load->library('form_validation');
    }

    public function index() {
        $data['mahasiswa'] = $this->Mahasiswa_model->getData();
        $data['title'] = 'Daftar Mahasiswa';
        $this->load->view('mahasiswa_view', $data);
    }

    // Method untuk AJAX - Simpan Data
    public function simpan() {
        $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
        $this->form_validation->set_rules('nim', 'NIM', 'required|trim|numeric|is_unique[mahasiswa.nim]');
        $this->form_validation->set_rules('prodi', 'Program Studi', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            // Return error validation
            $response = array(
                'status' => 'error',
                'message' => validation_errors()
            );
        } else {
            $data = array(
                'nama' => $this->input->post('nama'),
                'nim' => $this->input->post('nim'),
                'prodi' => $this->input->post('prodi')
            );
            
            if($this->Mahasiswa_model->insertData($data)) {
                $response = array(
                    'status' => 'success',
                    'message' => 'Data mahasiswa berhasil ditambahkan!'
                );
            } else {
                $response = array(
                    'status' => 'error',
                    'message' => 'Gagal menambahkan data mahasiswa!'
                );
            }
        }
        
        echo json_encode($response);
    }

    // Method untuk AJAX - Get Data by ID
    public function get_mahasiswa($id) {
        $data = $this->Mahasiswa_model->getById($id);
        echo json_encode($data);
    }

    // Method untuk AJAX - Update Data
    public function update() {
        $id = $this->input->post('id');
        
        $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
        $this->form_validation->set_rules('nim', 'NIM', 'required|trim|numeric');
        $this->form_validation->set_rules('prodi', 'Program Studi', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $response = array(
                'status' => 'error',
                'message' => validation_errors()
            );
        } else {
            $data = array(
                'nama' => $this->input->post('nama'),
                'nim' => $this->input->post('nim'),
                'prodi' => $this->input->post('prodi')
            );
            
            if($this->Mahasiswa_model->updateData($id, $data)) {
                $response = array(
                    'status' => 'success',
                    'message' => 'Data mahasiswa berhasil diupdate!'
                );
            } else {
                $response = array(
                    'status' => 'error',
                    'message' => 'Gagal mengupdate data mahasiswa!'
                );
            }
        }
        
        echo json_encode($response);
    }

    // Method untuk AJAX - Delete Data
    public function delete($id) {
        if($this->Mahasiswa_model->deleteData($id)) {
            $response = array(
                'status' => 'success',
                'message' => 'Data mahasiswa berhasil dihapus!'
            );
        } else {
            $response = array(
                'status' => 'error',
                'message' => 'Gagal menghapus data mahasiswa!'
            );
        }
        
        echo json_encode($response);
    }
}