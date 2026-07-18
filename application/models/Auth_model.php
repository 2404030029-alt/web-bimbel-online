<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Auth model
 * @property CI_DB_query_builder $db
 * @property CI_Loader $load
 * @property CI_Session $session
 */
class Auth_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function check_login($email, $password) {
        $this->db->where('email', $email);
        $query = $this->db->get('users');
        $user = $query->row();

        if ($user && password_verify($password, $user->password_hash)) {
            return $user;
        }

        return FALSE;
    }
}
