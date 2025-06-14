<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Critique extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Model_critique');
        $this->load->model('Model_tvshow');  // pour vérifier si la série existe
        $this->load->library('session');
        $this->load->helper('url');
    }

    // Formulaire d'ajout de critique
    public function ajouter($tvshow_id) {
        // Vérifier si l'utilisateur est connecté
        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
            return;
        }

        // Vérifie si la série existe
        $tvshow = $this->Model_tvshow->getTvshowById($tvshow_id);
        if (!$tvshow) {
            show_404();
            return;
        }

        $genres = $this->Model_tvshow->getAllGenres();
        $this->load->view('layout/header', ['genres' => $genres]);

        if ($this->input->post()) {
            $note = $this->input->post('note');
            $commentaire = $this->input->post('commentaire');

            $this->Model_critique->ajouterCritique(
                $tvshow_id,
                $this->session->userdata('user_id'),
                $note,
                $commentaire
            );

            redirect('index.php/tvshow/detail/' . $tvshow_id);
        } else {
            $this->load->view('ajouter_critique', ['tvshow' => $tvshow]);
        }

        $this->load->view('layout/footer');
    }
}
