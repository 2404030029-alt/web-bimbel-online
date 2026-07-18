<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Dashboard controller
 * @property CI_Input $input
 * @property CI_Session $session
 * @property CI_DB_query_builder $db
 * @property CI_Loader $load
 * @property Dashboard_model $Dashboard_model
 */
class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        $this->load->model('Dashboard_model');
    }

    public function index() {
        $role = $this->session->userdata('role');
        $data['stats'] = $this->Dashboard_model->get_stats();
        $data['recent_activity'] = $this->Dashboard_model->get_recent_activity();
        if ($role === 'admin') {
            $this->load->view('dashboard/index', $data);
        } elseif ($role === 'pengajar') {
            $this->load->view('dashboard/teacher', $data);
        } else {
            $this->load->view('dashboard/student', $data);
        }
    }
}
