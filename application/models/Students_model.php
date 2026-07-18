<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Students model
 * @property CI_DB_query_builder $db
 * @property CI_Loader $load
 * @property CI_Session $session
 */
class Students_model extends CI_Model {

    public function count_all() {
        return $this->db->count_all('students');
    }

    public function get_students($limit, $offset) {
        $this->db->limit($limit, $offset);
        $this->db->order_by('id', 'desc');
        return $this->db->get('students')->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where('students', array('id' => $id))->row();
    }

    public function create($data) {
        return $this->db->insert('students', $data);
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update('students', $data);
    }

    public function delete($id) {
        return $this->db->where('id', $id)->delete('students');
    }
}
