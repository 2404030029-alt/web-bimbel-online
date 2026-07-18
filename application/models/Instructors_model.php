<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Instructors model
 * @property CI_DB_query_builder $db
 * @property CI_Loader $load
 * @property CI_Session $session
 */
class Instructors_model extends CI_Model {

    public function get_all() {
        $this->db->order_by('id', 'desc');
        return $this->db->get('instructors')->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where('instructors', array('id' => $id))->row();
    }

    public function create($data) {
        return $this->db->insert('instructors', $data);
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update('instructors', $data);
    }

    public function delete($id) {
        return $this->db->where('id', $id)->delete('instructors');
    }
}
