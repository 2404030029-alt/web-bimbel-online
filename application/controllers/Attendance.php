<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Attendance extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->model('Attendance_model');
        $this->load->helper('role');
        enforce_teacher_or_admin();
    }

    public function index()
    {
        $data['records'] = $this->Attendance_model->get_all();
        $this->load->view('attendance/index', $data);
    }

    public function mark()
    {
        if ($this->input->method() === 'post') {
            $payload = [
                'class_id' => $this->input->post('class_id'),
                'student_id' => $this->input->post('student_id'),
                'status' => $this->input->post('status'),
                'date' => date('Y-m-d')
            ];
            $this->Attendance_model->insert($payload);
            $this->session->set_flashdata('success', 'Absen tersimpan.');
            redirect('attendance');
        }
        $this->load->view('attendance/mark');
    }
}
