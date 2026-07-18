<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Enrollments model
 * @property CI_DB_query_builder $db
 * @property CI_Loader $load
 * @property CI_Session $session
 */
class Enrollments_model extends CI_Model {

    public function get_all() {
        $this->db->select('enrollments.*, students.name as student_name, classes.name as class_name');
        $this->db->from('enrollments');
        $this->db->join('students', 'students.id = enrollments.student_id', 'left');
        $this->db->join('classes', 'classes.id = enrollments.class_id', 'left');
        $this->db->order_by('enrollments.id', 'desc');
        return $this->db->get()->result();
    }

    public function get_students() {
        return $this->db->order_by('id', 'desc')->get('students')->result();
    }

    public function get_classes() {
        return $this->db->order_by('id', 'desc')->get('classes')->result();
    }

    public function create($data) {
        return $this->db->insert('enrollments', $data);
    }

    public function delete($id) {
        return $this->db->where('id', $id)->delete('enrollments');
    }
}
