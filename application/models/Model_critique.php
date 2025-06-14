<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_critique extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Ajouter une critique
    public function ajouterCritique($tvshow_id, $user_id, $note, $commentaire) {
        $sql = "INSERT INTO critiques (tvshow_id, user_id, note, commentaire) VALUES (?, ?, ?, ?)";
        return $this->db->query($sql, [$tvshow_id, $user_id, $note, $commentaire]);
    }

    // Récupérer les critiques d'une série
    public function getCritiquesByTvshow($tvshow_id) {
        $sql = "
            SELECT critiques.*, users.firstname, users.lastname
            FROM critiques
            JOIN users ON users.id = critiques.user_id
            WHERE tvshow_id = ?
            ORDER BY created_at DESC
        ";
        $query = $this->db->query($sql, [$tvshow_id]);
        return $query->result();
    }

    // Calculer la note moyenne d'une série
    public function getMoyenneByTvshow($tvshow_id) {
        $sql = "SELECT AVG(note) AS moyenne FROM critiques WHERE tvshow_id = ?";
        $query = $this->db->query($sql, [$tvshow_id]);
        return $query->row()->moyenne;
    }
}
