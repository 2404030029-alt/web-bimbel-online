<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Classes controller
 * @property CI_Input $input
 * @property CI_Session $session
 * @property CI_DB_query_builder $db
 * @property CI_Loader $load
 * @property Classes_model $Classes_model
 * @property CI_Form_validation $form_validation
 */
class Classes extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        // Pastikan library form_validation dimuat
        $this->load->library('form_validation');
        $this->load->model('Classes_model');
    }

    public function index() {
        $data['classes'] = $this->Classes_model->get_all();
        $this->load->view('classes/index', $data);
    }

    public function create() {
        enforce_admin();
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $this->form_validation->set_rules('name', 'Nama Kelas', 'required');
            $this->form_validation->set_rules('category', 'Kategori', 'required');
            $this->form_validation->set_rules('quota', 'Kuota', 'required|numeric');
            $this->form_validation->set_rules('description', 'Deskripsi', 'required');
            if ($this->form_validation->run() !== FALSE) {
                $data = array(
                    'name' => $this->input->post('name'),
                    'category' => $this->input->post('category'),
                    'quota' => $this->input->post('quota'),
                    'description' => $this->input->post('description'),
                    'created_at' => date('Y-m-d H:i:s')
                );
                $this->Classes_model->create($data);
                $this->session->set_flashdata('success', 'Kelas berhasil ditambahkan.');
                redirect('classes');
            }
        }
        $this->load->view('classes/create');
    }

    public function edit($id) {
        enforce_admin();
        $class = $this->Classes_model->get_by_id($id);
        if (!$class) redirect('classes');
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $this->form_validation->set_rules('name', 'Nama Kelas', 'required');
            $this->form_validation->set_rules('category', 'Kategori', 'required');
            $this->form_validation->set_rules('quota', 'Kuota', 'required|numeric');
            $this->form_validation->set_rules('description', 'Deskripsi', 'required');
            if ($this->form_validation->run() !== FALSE) {
                $data = array(
                    'name' => $this->input->post('name'),
                    'category' => $this->input->post('category'),
                    'quota' => $this->input->post('quota'),
                    'description' => $this->input->post('description')
                );
                $this->Classes_model->update($id, $data);
                $this->session->set_flashdata('success', 'Kelas berhasil diperbarui.');
                redirect('classes');
            }
        }
        $data['class'] = $class;
        $this->load->view('classes/edit', $data);
    }

    public function delete($id) {
        enforce_admin();
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            show_error('Metode tidak diizinkan', 405);
        }
        $this->Classes_model->delete($id);
        $this->session->set_flashdata('success', 'Kelas berhasil dihapus.');
        redirect('classes');
    }
}
