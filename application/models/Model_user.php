<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_user extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Vérifie login + mot de passe.
     * Retourne l'utilisateur si ok, sinon false.
     * Ici on suppose que le mot de passe est stocké en clair (à améliorer)
     */
    public function checkLogin($login, $password) {
        $query = $this->db->get_where('users', ['login' => $login, 'password' => $password]);
        if ($query->num_rows() === 1) {
            return $query->row(); // retourne l'objet utilisateur
        }
        return false;
    }
    public function userExists($login) {
    $query = $this->db->get_where('users', ['login' => $login]);
    return $query->num_rows() > 0;
}

    public function registerUser($login, $password) {
        $this->db->insert('users', ['login' => $login, 'password' => $password]);
    }

}
