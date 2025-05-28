 <?php
 defined('BASEPATH') OR exit('No direct script access allowed');

 class Model_tvshow extends CI_Model
 {
 	public function __construct()
 	{
 		parent::__construct();
 		$this->load->database();
 	}

 	/** Toutes les séries + poster + nb de saisons */
 	public function getTvshows()
 	{
 		$sql = "
 		SELECT  tvshow.id,
 		tvshow.name,
 		poster.jpeg,
 		(SELECT COUNT(*) FROM season WHERE season.tvShowId = tvshow.id) AS seasons_count
 		FROM tvshow
 		JOIN poster ON poster.id = tvshow.posterId
 		";
 		return $this->db->query($sql)->result();
 	}

 	/** Une série par son id */
 	public function getTvshowById($id)
 	{
 		return $this->db
 		->select('tvshow.*, poster.jpeg')
 		->join('poster', 'poster.id = tvshow.posterId')
 		->get_where('tvshow', ['tvshow.id' => $id])
 		->row();
 	}

 	/** Tous les épisodes d’une série, triés par saison puis numéro d’épisode */
 	public function getEpisodesByTvshowId($tvShowId)
 	{
 		return $this->db
 		->select('season.seasonNumber   AS season_number,
 			episode.episodeNumber AS episode_number,
 			episode.name      	AS episode_name')
 		->from('season')
 		->join('episode', 'episode.seasonId = season.id')
 		->where('season.tvShowId', $tvShowId)
 		->order_by('season.seasonNumber', 'ASC')
 		->order_by('episode.episodeNumber', 'ASC')
 		->get()
 		->result();
 	}
// Récupérer toutes les séries d'un genre
    public function getTvshowsByGenre($genre)
    {
        $sql = "
        SELECT tvshow.id, tvshow.name, poster.jpeg,
        (SELECT COUNT(*) FROM season WHERE season.tvShowId = tvshow.id) AS seasons_count
        FROM tvshow
        JOIN poster ON poster.id = tvshow.posterId
        JOIN tvshow_genre ON tvshow_genre.tvShowId = tvshow.id
        JOIN genre ON genre.id = tvshow_genre.genreId
        WHERE genre.name = ?
        ";
        return $this->db->query($sql, [$genre])->result();
    }

// Récupérer tous les genres disponibles
    public function getAllGenres()
    {
        return $this->db->select('name')->from('genre')->order_by('name')->get()->result();
    }

// Recherche + genre (optionnel)
    public function searchTvshows($query, $genre = null)
    {
        $sql = "
        SELECT tvshow.id, tvshow.name, poster.jpeg,
        (SELECT COUNT(*) FROM season WHERE season.tvShowId = tvshow.id) AS seasons_count
        FROM tvshow
        JOIN poster ON poster.id = tvshow.posterId
        WHERE tvshow.name LIKE ?
        ";

        $params = ['%' . $query . '%'];

        if (!empty($genre)) {
            $sql .= " AND tvshow.id IN (
            SELECT tvshow_genre.tvShowId
            FROM tvshow_genre
            JOIN genre ON genre.id = tvshow_genre.genreId
            WHERE genre.name = ?
        )";
        $params[] = $genre;
    }

    return $this->db->query($sql, $params)->result();
}

public function getLogin($login, $password)
{
    return $this->db
    ->get_where('user', ['email' => $login, 'password' => $password])
    ->result();
}

}


