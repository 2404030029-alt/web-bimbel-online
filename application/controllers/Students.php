<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Students controller
 * @property CI_Input $input
 * @property CI_Session $session
 * @property CI_DB_query_builder $db
 * @property CI_Loader $load
 * @property Students_model $Students_model
 * @property CI_Form_validation $form_validation
 * @property CI_Upload $upload
 * @property CI_Pagination $pagination
 */
class Students extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        $this->load->model('Students_model');
    }

    public function index() {
        $this->load->library('pagination');
        $config['base_url'] = site_url('students/index');
        $config['total_rows'] = $this->Students_model->count_all();
        $config['per_page'] = 10;
        $config['uri_segment'] = 3;
        $config['reuse_query_string'] = TRUE;
        $this->pagination->initialize($config);

        $page = 0;
        if (!empty($_SERVER['REQUEST_URI'])) {
            $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            $segments = array_values(array_filter(explode('/', $path)));
            $pos = array_search('students', $segments);
            if ($pos !== false && isset($segments[$pos + 1]) && is_numeric($segments[$pos + 1])) {
                $page = (int) $segments[$pos + 1];
            }
        }
        $data['students'] = $this->Students_model->get_students($config['per_page'], $page);
        $data['pagination'] = $this->pagination->create_links();
        $this->load->view('students/index', $data);
    }

    public function create() {
        enforce_admin();
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $this->form_validation->set_rules('name', 'Nama', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('phone', 'No HP', 'required');
            $this->form_validation->set_rules('address', 'Alamat', 'required');

            if ($this->form_validation->run() !== FALSE) {
                $photo = null;
                if (!empty($_FILES['photo']['name'])) {
                    $upload = $this->upload_photo();
                    if ($upload['status']) {
                        $photo = $upload['file_name'];
                    } else {
                        $this->session->set_flashdata('error', $upload['message']);
                        redirect('students/create');
                        return;
                    }
                }

                $data = array(
                    'name' => $this->input->post('name'),
                    'email' => $this->input->post('email'),
                    'phone' => $this->input->post('phone'),
                    'address' => $this->input->post('address'),
                    'photo' => $photo,
                    'created_at' => date('Y-m-d H:i:s')
                );
                $this->Students_model->create($data);
                $this->session->set_flashdata('success', 'Siswa berhasil ditambahkan.');
                redirect('students');
            }
        }
        $this->load->view('students/create');
    }

    public function edit($id) {
        enforce_admin();
        $id = (int) $id;
        if ($id <= 0) {
            $this->session->set_flashdata('error', 'ID siswa tidak valid.');
            redirect('students');
            return;
        }

        $student = $this->Students_model->get_by_id($id);
        if (!$student) {
            $this->session->set_flashdata('error', 'Siswa tidak ditemukan.');
            redirect('students');
            return;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $this->form_validation->set_rules('name', 'Nama', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('phone', 'No HP', 'required');
            $this->form_validation->set_rules('address', 'Alamat', 'required');

            if ($this->form_validation->run() !== FALSE) {
                $data = array(
                    'name' => $this->input->post('name'),
                    'email' => $this->input->post('email'),
                    'phone' => $this->input->post('phone'),
                    'address' => $this->input->post('address')
                );
                if (isset($_FILES['photo']) && !empty($_FILES['photo']['name'])) {
                    $upload = $this->upload_photo();
                    if ($upload['status']) {
                        $data['photo'] = $upload['file_name'];
                        if ($student->photo && file_exists(FCPATH . 'uploads/' . $student->photo)) {
                            unlink(FCPATH . 'uploads/' . $student->photo);
                        }
                    } else {
                        $this->session->set_flashdata('error', $upload['message']);
                        redirect('students/edit/' . $id);
                        return;
                    }
                }
                $this->Students_model->update($id, $data);
                $this->session->set_flashdata('success', 'Siswa berhasil diperbarui.');
                redirect('students');
            }
        }

        $data['student'] = $student;
        $this->load->view('students/edit', $data);
    }

    public function delete($id) {
        enforce_admin();
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            show_error('Metode tidak diizinkan', 405);
        }

        $id = (int) $id;
        if ($id <= 0) {
            $this->session->set_flashdata('error', 'ID siswa tidak valid.');
            redirect('students');
            return;
        }

        $student = $this->Students_model->get_by_id($id);
        if ($student && !empty($student->photo) && file_exists(FCPATH . 'uploads/' . $student->photo)) {
            @unlink(FCPATH . 'uploads/' . $student->photo);
        }

        $this->Students_model->delete($id);
        $this->session->set_flashdata('success', 'Siswa berhasil dihapus.');
        redirect('students');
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
