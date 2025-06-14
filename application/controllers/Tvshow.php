<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tvshow extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Model_tvshow');
		$this->load->helper('html');
		$this->load->helper('url');
		$this->load->library('session');
	}

	public function index() {
		$genre = $this->input->get('type');
		$search = $this->input->get('search');

		$tvshow = $this->Model_tvshow->getTvshowFiltered($genre, $search);
		$genres = $this->Model_tvshow->getAllGenres();

		$this->load->view('layout/header', ['genres' => $genres]);
		$this->load->view('tvshow_list', ['tvshow' => $tvshow]);
		$this->load->view('layout/footer');
	}



	public function detail($id) {
    $this->load->model('Model_critique');

    $tvshow = $this->Model_tvshow->getTvshowById($id);
    $episodes = $this->Model_tvshow->getEpisodesByTvshow($id);
    $genres = $this->Model_tvshow->getAllGenres();
    $critiques = $this->Model_critique->getCritiquesByTvshow($id);
    $moyenne = $this->Model_critique->getMoyenneByTvshow($id);

    $this->load->view('layout/header', ['genres' => $genres]);
    $this->load->view('tvshow_detail', [
        'tvshow' => $tvshow,
        'episodes' => $episodes,
        'critiques' => $critiques,
        'moyenne' => $moyenne
    ]);
    $this->load->view('layout/footer');
}


}
