<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Materials model
 * @property CI_DB_query_builder $db
 * @property CI_Loader $load
 * @property CI_Session $session
 */
class Materials_model extends CI_Model {

    public function get_all() {
        $this->db->select('materials.*, classes.name as class_name');
        $this->db->from('materials');
        $this->db->join('classes', 'classes.id = materials.class_id', 'left');
        $this->db->order_by('materials.id', 'desc');
        return $this->db->get()->result();
    }

    public function get_classes() {
        return $this->db->get('classes')->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where('materials', array('id' => $id))->row();
    }

    public function create($data) {
        return $this->db->insert('materials', $data);
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update('materials', $data);
    }

    public function delete($id) {
        return $this->db->where('id', $id)->delete('materials');
    }
}
