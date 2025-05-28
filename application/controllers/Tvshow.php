<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tvshow extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_tvshow');
        $this->load->helper(['url', 'html']);
    }

    /* liste des séries avec possibilité de recherche */
    public function index()
    {
        $search = $this->input->get('search');
        $genre = $this->input->get('type');

        if (!empty($search) || !empty($genre)) {
            $data['tvshows'] = $this->Model_tvshow->searchTvshows($search ?? '', $genre);
        } else {
            $data['tvshows'] = $this->Model_tvshow->getTvshows();
        }

    $data['genres'] = $this->Model_tvshow->getAllGenres();

    $this->load->view('layout/header', ['genres' => $data['genres']]); 
    $this->load->view('tvshow_list', $data);
    $this->load->view('layout/footer');
}


/** Détail d’une série + ses épisodes */
public function detail($id = 0)
{
    $data['tvshow'] = $this->Model_tvshow->getTvshowById($id);
    if (!$data['tvshow']) {
        show_404();
    }

    $data['episodes'] = $this->Model_tvshow->getEpisodesByTvshowId($id);
    $data['genres'] = $this->Model_tvshow->getAllGenres();

    $this->load->view('layout/header', ['genres' => $data['genres']]);
    $this->load->view('tvshow_detail', $data);
    $this->load->view('layout/footer');
}




}
