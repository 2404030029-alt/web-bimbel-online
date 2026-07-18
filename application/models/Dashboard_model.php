<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Dashboard model
 * @property CI_DB_query_builder $db
 * @property CI_Loader $load
 * @property CI_Session $session
 */
class Dashboard_model extends CI_Model {

    public function get_stats() {
        return array(
            'students' => $this->db->count_all('students'),
            'classes' => $this->db->count_all('classes'),
            'materials' => $this->db->count_all('materials'),
            'instructors' => $this->db->count_all('instructors')
        );
    }

    public function get_recent_activity() {
        $data = array();

        $students = $this->db->select('name, created_at')->from('students')->order_by('created_at', 'desc')->limit(3)->get()->result();
        foreach ($students as $row) {
            $data[] = array('label' => 'Student added', 'name' => $row->name, 'time' => $row->created_at);
        }

        $materials = $this->db->select('title, created_at')->from('materials')->order_by('created_at', 'desc')->limit(3)->get()->result();
        foreach ($materials as $row) {
            $data[] = array('label' => 'Material uploaded', 'name' => $row->title, 'time' => $row->created_at);
        }

        usort($data, function($a, $b){ return strcmp($b['time'], $a['time']); });
        return array_slice($data, 0, 6);
    }
}
