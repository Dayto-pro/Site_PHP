<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Model_user');
        $this->load->library('session');
        $this->load->helper('url');
    }

    public function login() {
 
         $this->load->view('connexion');
        $this->load->view('layout/footer');
    }

    public function do_login() {
        $email = $this->input->post('email');
        $password = $this->input->post('password');

        $user = $this->Model_user->login($email, $password);

        if ($user) {
            $this->session->set_userdata('user_id', $user->id);
            $this->session->set_userdata('firstname', $user->firstname);
            redirect('');
        } else {
            $this->session->set_flashdata('error', "Identifiants incorrects.");
            redirect('index.php/auth/login');
        }
    }

    public function register() {
        $this->load->view('register');
        $this->load->view('layout/footer');
    }

    public function do_register() {
        $firstname = $this->input->post('firstname');
        $lastname = $this->input->post('lastname');
        $email = $this->input->post('email');
        $password = $this->input->post('password');
        $password_confirm = $this->input->post('password_confirm');

        if ($password != $password_confirm) {
            $data['error'] = "Les mots de passe ne correspondent pas.";
     
            $this->load->view('register', $data);
            $this->load->view('layout/footer');
            return;
        }

        if (!$this->Model_user->is_email_unique($email)) {
            $data['error'] = "Email déjà utilisé.";
            $this->load->view('register', $data);
            $this->load->view('layout/footer');
            return;
        }

        $success = $this->Model_user->register($firstname, $lastname, $email, $password);
        if ($success) {
            $this->session->set_flashdata('success', "Inscription réussie, vous pouvez vous connecter.");
            redirect('index.php/auth/login');
        } else {
            $data['error'] = "Erreur lors de l'inscription.";
            $this->load->view('register', $data);
            $this->load->view('layout/footer');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('');
    }
}
