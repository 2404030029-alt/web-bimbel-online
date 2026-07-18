<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Assignments extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->model('Assignments_model');
        $this->load->helper('role');
        enforce_login();
    }

    public function index()
    {
        $user_id = $this->session->userdata('user_id');
        $data['assignments'] = $this->Assignments_model->get_by_user($user_id);
        $this->load->view('assignments/index', $data);
    }

    public function create()
    {
        if ($this->input->method() === 'post') {
            if (!empty($_FILES['file']['name'])) {
                $uploadPath = FCPATH . 'uploads/assignments/';
                if (!is_dir($uploadPath)) mkdir($uploadPath, 0755, true);
                $filename = time() . '_' . basename($_FILES['file']['name']);
                move_uploaded_file($_FILES['file']['tmp_name'], $uploadPath . $filename);
                $payload = [
                    'user_id' => $this->session->userdata('user_id'),
                    'title' => $this->input->post('title'),
                    'file' => $filename,
                    'created_at' => date('Y-m-d H:i:s')
                ];
                $this->Assignments_model->insert($payload);
                $this->session->set_flashdata('success', 'Tugas berhasil diunggah.');
                redirect('assignments');
            }
        }
        $this->load->view('assignments/create');
    }
}
