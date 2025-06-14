<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Model_tvshow extends CI_Model {

	public function __construct(){
		$this->load->database();
	}

	// Liste de tous les tvshows
	public function getTvshow(){
		$query = $this->db->query("
			SELECT tvshow.name, tvshow.id, jpeg,
				(SELECT COUNT(*) FROM season WHERE season.tvShowId = tvshow.id) AS nb
			FROM tvshow
			JOIN poster ON tvshow.posterId = poster.id
		");
		return $query->result();
	}

	// Détail d'une série par ID
	public function getTvshowById($id){
		$query = $this->db->query("
			SELECT tvshow.name, tvshow.id, jpeg
			FROM tvshow
			JOIN poster ON tvshow.posterId = poster.id
			WHERE tvshow.id = ?", array($id)
		);
		return $query->row();
	}
	public function getTvshowFiltered($genre = null, $search = null) {
		$sql = "
			SELECT tvshow.name, tvshow.id, jpeg,
				(SELECT COUNT(*) FROM season WHERE season.tvShowId = tvshow.id) AS nb
			FROM tvshow
			JOIN poster ON tvshow.posterId = poster.id
			LEFT JOIN tvshow_genre ON tvshow.id = tvshow_genre.tvShowId
			LEFT JOIN genre ON tvshow_genre.genreId = genre.id
			WHERE 1=1
		";

		$params = [];

		if (!empty($genre)) {
			$sql .= " AND genre.name = ?";
			$params[] = $genre;
		}

		if (!empty($search)) {
			$sql .= " AND tvshow.name LIKE ?";
			$params[] = "%{$search}%";
		}

		$sql .= " GROUP BY tvshow.id";

		$query = $this->db->query($sql, $params);
		return $query->result();
	}


	// Récupérer les épisodes d'une série par ID
	public function getEpisodesByTvshow($id){
		$query = $this->db->query("
			SELECT episode.name AS episode_name, episode.episodeNumber AS episode_number, season.seasonNumber AS season_number
			FROM episode
			JOIN season ON season.id = episode.seasonId
			WHERE season.tvShowId = ?
			ORDER BY season.seasonNumber, episode.episodeNumber
		", array($id));
		return $query->result();
	}

	// ✅ Nouvelle méthode pour récupérer tous les genres
	public function getAllGenres() {
		$query = $this->db->query("SELECT id, name FROM genre ORDER BY name ASC");
		return $query->result();
	}
}
