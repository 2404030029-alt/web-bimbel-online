<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Grades extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->model('Grades_model');
        $this->load->helper('role');
        enforce_teacher_or_admin();
    }

    public function index()
    {
        $data['grades'] = $this->Grades_model->get_all();
        $this->load->view('grades/index', $data);
    }

    public function edit($id)
    {
        $grade = $this->Grades_model->get($id);
        if (!$grade) show_404();
        if ($this->input->method() === 'post') {
            $payload = [
                'score' => $this->input->post('score'),
                'notes' => $this->input->post('notes'),
            ];
            $this->Grades_model->update($id, $payload);
            $this->session->set_flashdata('success', 'Nilai diperbarui.');
            redirect('grades');
        }
        $data['grade'] = $grade;
        $this->load->view('grades/edit', $data);
    }

    public function create()
    {
        if ($this->input->method() === 'post') {
            $payload = [
                'student_id' => $this->input->post('student_id'),
                'material_id' => $this->input->post('material_id'),
                'score' => $this->input->post('score'),
                'notes' => $this->input->post('notes'),
            ];
            $this->Grades_model->insert($payload);
            $this->session->set_flashdata('success', 'Nilai ditambahkan.');
            redirect('grades');
        }
        $this->load->view('grades/create');
    }
}
