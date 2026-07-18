<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Materials controller
 * @property CI_Input $input
 * @property CI_Session $session
 * @property CI_DB_query_builder $db
 * @property CI_Loader $load
 * @property Materials_model $Materials_model
 * @property CI_Form_validation $form_validation
 * @property CI_Upload $upload
 */
class Materials extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        $this->load->model('Materials_model');
    }

    public function index() {
        $data['materials'] = $this->Materials_model->get_all();
        $this->load->view('materials/index', $data);
    }

    public function create() {
        enforce_teacher_or_admin();
        $data['classes'] = $this->Materials_model->get_classes();
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $this->form_validation->set_rules('title', 'Judul Materi', 'required');
            $this->form_validation->set_rules('class_id', 'Kelas', 'required');
            $this->form_validation->set_rules('description', 'Deskripsi', 'required');
            $this->form_validation->set_rules('youtube_link', 'Link Youtube', 'required');
            if ($this->form_validation->run() !== FALSE) {
                $upload = $this->upload_pdf();
                if ($upload['status']) {
                    $data_insert = array(
                        'title' => $this->input->post('title'),
                        'class_id' => $this->input->post('class_id'),
                        'description' => $this->input->post('description'),
                        'pdf_file' => $upload['file_name'],
                        'youtube_link' => $this->input->post('youtube_link'),
                        'created_at' => date('Y-m-d H:i:s')
                    );
                    $this->Materials_model->create($data_insert);
                    $this->session->set_flashdata('success', 'Materi berhasil ditambahkan.');
                    redirect('materials');
                } else {
                    $this->session->set_flashdata('error', $upload['message']);
                }
            }
        }
        $this->load->view('materials/create', $data);
    }

    public function edit($id) {
        enforce_teacher_or_admin();
        $material = $this->Materials_model->get_by_id($id);
        if (!$material) redirect('materials');
        $data['material'] = $material;
        $data['classes'] = $this->Materials_model->get_classes();
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $this->form_validation->set_rules('title', 'Judul Materi', 'required');
            $this->form_validation->set_rules('class_id', 'Kelas', 'required');
            $this->form_validation->set_rules('description', 'Deskripsi', 'required');
            $this->form_validation->set_rules('youtube_link', 'Link Youtube', 'required');
            if ($this->form_validation->run() !== FALSE) {
                $data_insert = array(
                    'title' => $this->input->post('title'),
                    'class_id' => $this->input->post('class_id'),
                    'description' => $this->input->post('description'),
                    'youtube_link' => $this->input->post('youtube_link')
                );
                if (!empty($_FILES['pdf_file']['name'])) {
                    $upload = $this->upload_pdf();
                    if ($upload['status']) {
                        $data_insert['pdf_file'] = $upload['file_name'];
                        if ($material->pdf_file && file_exists(FCPATH . 'uploads/' . $material->pdf_file)) {
                            unlink(FCPATH . 'uploads/' . $material->pdf_file);
                        }
                    } else {
                        $this->session->set_flashdata('error', $upload['message']);
                        redirect('materials/edit/' . $id);
                    }
                }
                $this->Materials_model->update($id, $data_insert);
                $this->session->set_flashdata('success', 'Materi berhasil diperbarui.');
                redirect('materials');
            }
        }
        $this->load->view('materials/edit', $data);
    }

    public function delete($id) {
        enforce_teacher_or_admin();
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            show_error('Metode tidak diizinkan', 405);
        }
        $material = $this->Materials_model->get_by_id($id);
        if ($material && $material->pdf_file && file_exists(FCPATH . 'uploads/' . $material->pdf_file)) {
            @unlink(FCPATH . 'uploads/' . $material->pdf_file);
        }
        $this->Materials_model->delete($id);
        $this->session->set_flashdata('success', 'Materi berhasil dihapus.');
        redirect('materials');
    }

    private function upload_pdf() {
        $config['upload_path'] = FCPATH . 'uploads/';
        $config['allowed_types'] = 'pdf';
        $config['max_size'] = 4096;
        $config['encrypt_name'] = TRUE;
        $this->upload->initialize($config);
        if ($this->upload->do_upload('pdf_file')) {
            return array('status' => TRUE, 'file_name' => $this->upload->data('file_name'));
        }
        return array('status' => FALSE, 'message' => $this->upload->display_errors('', ''));
    }
}
