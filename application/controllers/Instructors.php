<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Instructors controller
 * @property CI_Input $input
 * @property CI_Session $session
 * @property CI_DB_query_builder $db
 * @property CI_Loader $load
 * @property Instructors_model $Instructors_model
 * @property CI_Form_validation $form_validation
 * @property CI_Upload $upload
 */
class Instructors extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        $this->load->model('Instructors_model');
    }

    public function index() {
        $data['instructors'] = $this->Instructors_model->get_all();
        $this->load->view('instructors/index', $data);
    }

    public function create() {
        enforce_admin();
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $this->form_validation->set_rules('name', 'Nama', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('phone', 'No HP', 'required');
            $this->form_validation->set_rules('subject', 'Mata Pelajaran', 'required');
            if ($this->form_validation->run() !== FALSE) {
                $photo = null;
                if (!empty($_FILES['photo']['name'])) {
                    $upload = $this->upload_photo();
                    if ($upload['status']) {
                        $photo = $upload['file_name'];
                    } else {
                        $this->session->set_flashdata('error', $upload['message']);
                        redirect('instructors/create');
                        return;
                    }
                }

                $data = array(
                    'name' => $this->input->post('name'),
                    'email' => $this->input->post('email'),
                    'phone' => $this->input->post('phone'),
                    'subject' => $this->input->post('subject'),
                    'photo' => $photo,
                    'created_at' => date('Y-m-d H:i:s')
                );
                $this->Instructors_model->create($data);
                $this->session->set_flashdata('success', 'Pengajar berhasil ditambahkan.');
                redirect('instructors');
            }
        }
        $this->load->view('instructors/create');
    }

    public function edit($id) {
        enforce_admin();
        $instructor = $this->Instructors_model->get_by_id($id);
        if (!$instructor) redirect('instructors');
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $this->form_validation->set_rules('name', 'Nama', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('phone', 'No HP', 'required');
            $this->form_validation->set_rules('subject', 'Mata Pelajaran', 'required');
            if ($this->form_validation->run() !== FALSE) {
                $data = array(
                    'name' => $this->input->post('name'),
                    'email' => $this->input->post('email'),
                    'phone' => $this->input->post('phone'),
                    'subject' => $this->input->post('subject')
                );
                if (!empty($_FILES['photo']['name'])) {
                    $upload = $this->upload_photo();
                    if ($upload['status']) {
                        $data['photo'] = $upload['file_name'];
                        if ($instructor->photo && file_exists(FCPATH . 'uploads/' . $instructor->photo)) {
                            unlink(FCPATH . 'uploads/' . $instructor->photo);
                        }
                    } else {
                        $this->session->set_flashdata('error', $upload['message']);
                        redirect('instructors/edit/' . $id);
                        return;
                    }
                }
                $this->Instructors_model->update($id, $data);
                $this->session->set_flashdata('success', 'Pengajar berhasil diperbarui.');
                redirect('instructors');
            }
        }
        $data['instructor'] = $instructor;
        $this->load->view('instructors/edit', $data);
    }

    public function delete($id) {
        enforce_admin();
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            show_error('Metode tidak diizinkan', 405);
        }
        $instructor = $this->Instructors_model->get_by_id($id);
        if ($instructor && $instructor->photo && file_exists(FCPATH . 'uploads/' . $instructor->photo)) {
            @unlink(FCPATH . 'uploads/' . $instructor->photo);
        }
        $this->Instructors_model->delete($id);
        $this->session->set_flashdata('success', 'Pengajar berhasil dihapus.');
        redirect('instructors');
    }

    private function upload_photo() {
        $config['upload_path'] = FCPATH . 'uploads/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size'] = 2048;
        $config['encrypt_name'] = TRUE;
        $this->upload->initialize($config);
        if ($this->upload->do_upload('photo')) {
            return array('status' => TRUE, 'file_name' => $this->upload->data('file_name'));
        }
        return array('status' => FALSE, 'message' => $this->upload->display_errors('', ''));
    }
}
