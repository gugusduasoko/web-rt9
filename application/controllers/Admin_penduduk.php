<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_penduduk extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Data_penduduk_model');
        if (!$this->session->userdata('is_admin')) {
            redirect('admin/login');
        }
    }

    public function index($page = 1)
    {
        $limit = 20;
        $offset = ($page - 1) * $limit;

        $data['residents'] = $this->Data_penduduk_model->get_residents($limit, $offset);
        $total = $this->Data_penduduk_model->count_residents();
        $data['total_pages'] = ceil($total / $limit);
        $data['current_page'] = $page;
        $data['page_title'] = 'Kelola Data Penduduk';

        $this->load->view('admin/header', $data);
        $this->load->view('admin/penduduk/list', $data);
        $this->load->view('admin/footer');
    }

    public function create()
    {
        $data['page_title'] = 'Tambah Penduduk';

        if ($this->input->post()) {
            $insert_data = [
                'nama' => $this->input->post('nama'),
                'nik' => $this->input->post('nik'),
                'jenis_kelamin' => $this->input->post('jenis_kelamin'),
                'tanggal_lahir' => $this->input->post('tanggal_lahir'),
                'alamat' => $this->input->post('alamat'),
                'pekerjaan' => $this->input->post('pekerjaan'),
                'status_perkawinan' => $this->input->post('status_perkawinan'),
                'agama' => $this->input->post('agama')
            ];

            if ($this->Data_penduduk_model->insert_resident($insert_data)) {
                $this->session->set_flashdata('success', 'Data penduduk berhasil ditambahkan!');
                redirect('admin_penduduk');
            }
        }

        $this->load->view('admin/header', $data);
        $this->load->view('admin/penduduk/create', $data);
        $this->load->view('admin/footer');
    }

    public function edit($id)
    {
        $data['resident'] = $this->Data_penduduk_model->get_resident_by_id($id);
        $data['page_title'] = 'Edit Penduduk';

        if (!$data['resident']) {
            show_404();
        }

        if ($this->input->post()) {
            $update_data = [
                'nama' => $this->input->post('nama'),
                'nik' => $this->input->post('nik'),
                'jenis_kelamin' => $this->input->post('jenis_kelamin'),
                'tanggal_lahir' => $this->input->post('tanggal_lahir'),
                'alamat' => $this->input->post('alamat'),
                'pekerjaan' => $this->input->post('pekerjaan'),
                'status_perkawinan' => $this->input->post('status_perkawinan'),
                'agama' => $this->input->post('agama')
            ];

            if ($this->Data_penduduk_model->update_resident($id, $update_data)) {
                $this->session->set_flashdata('success', 'Data penduduk berhasil diperbarui!');
                redirect('admin_penduduk');
            }
        }

        $this->load->view('admin/header', $data);
        $this->load->view('admin/penduduk/edit', $data);
        $this->load->view('admin/footer');
    }

    public function delete($id)
    {
        if ($this->Data_penduduk_model->delete_resident($id)) {
            $this->session->set_flashdata('success', 'Data penduduk berhasil dihapus!');
        }
        redirect('admin_penduduk');
    }
}
