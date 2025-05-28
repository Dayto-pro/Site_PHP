<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Connexion extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(['url', 'html', 'form']);
        $this->load->library('session');
        $this->load->model('Model_tvshow');
    }

    public function index(){
        $this->load->model('Model_tvshow');
        $data['genres'] = $this->Model_tvshow->getAllGenres();

        $this->load->view('layout/header', $data);
        $this->load->view('login');
        $this->load->view('layout/footer');
    }

    public function login() {
        $login = $this->input->post('login');
        $password = $this->input->post('password');

        $user = $this->Model_tvshow->getLogin($login, $password);

        if ($user) {
            $this->session->set_userdata('logged', true);
            $this->session->set_userdata('mail', $login);
            redirect('tvshow');
        } else {
            $data['error'] = "Identifiants invalides";
            $this->load->view('layout/header');
            $this->load->view('login', $data);
            $this->load->view('layout/footer');
        }
    }
}



