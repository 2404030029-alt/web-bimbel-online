<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Enrollments controller
 * @property CI_Input $input
 * @property CI_Session $session
 * @property CI_DB_query_builder $db
 * @property CI_Loader $load
 * @property Enrollments_model $Enrollments_model
 * @property CI_Form_validation $form_validation
 */
class Enrollments extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        $this->load->model('Enrollments_model');
    }

    public function index() {
        $data['enrollments'] = $this->Enrollments_model->get_all();
        $data['students'] = $this->Enrollments_model->get_students();
        $data['classes'] = $this->Enrollments_model->get_classes();
        $this->load->view('enrollments/index', $data);
    }

    public function create() {
        enforce_admin();
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $this->form_validation->set_rules('student_id', 'Siswa', 'required');
            $this->form_validation->set_rules('class_id', 'Kelas', 'required');

            if ($this->form_validation->run() !== FALSE) {
                $data = array(
                    'student_id' => $this->input->post('student_id'),
                    'class_id' => $this->input->post('class_id'),
                    'enrolled_at' => date('Y-m-d H:i:s')
                );
                $this->Enrollments_model->create($data);
                $this->session->set_flashdata('success', 'Penempatan siswa berhasil disimpan.');
            }
        }
        redirect('enrollments');
    }

    public function delete($id) {
        enforce_admin();
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            show_error('Metode tidak diizinkan', 405);
        }
        $this->Enrollments_model->delete($id);
        $this->session->set_flashdata('success', 'Enrolment berhasil dihapus.');
        redirect('enrollments');
    }
}
