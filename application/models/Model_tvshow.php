<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_tvshow extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /** Récupère toutes les séries avec leur poster et le nombre de saisons */
    public function getTvshows()
    {
        $sql = "
            SELECT tvshow.id, tvshow.name, poster.jpeg,
            (SELECT COUNT(*) FROM season WHERE season.tvShowId = tvshow.id) AS seasons_count
            FROM tvshow
            JOIN poster ON poster.id = tvshow.posterId
        ";
        return $this->db->query($sql)->result();
    }

    /** Récupère une série par son ID */
    public function getTvshowById($id)
    {
        return $this->db
            ->select('tvshow.*, poster.jpeg')
            ->join('poster', 'poster.id = tvshow.posterId')
            ->get_where('tvshow', ['tvshow.id' => $id])
            ->row();
    }

    /** Récupère tous les épisodes d’une série, triés par saison puis épisode */
    public function getEpisodesByTvshowId($tvShowId)
    {
        return $this->db
            ->select('season.seasonNumber AS season_number, episode.episodeNumber AS episode_number, episode.name AS episode_name')
            ->from('season')
            ->join('episode', 'episode.seasonId = season.id')
            ->where('season.tvShowId', $tvShowId)
            ->order_by('season.seasonNumber', 'ASC')
            ->order_by('episode.episodeNumber', 'ASC')
            ->get()
            ->result();
    }

    /** Récupère toutes les séries d’un genre donné */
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

    /** Récupère tous les genres disponibles */
    public function getAllGenres()
    {
        return $this->db
            ->select('name')
            ->from('genre')
            ->order_by('name')
            ->get()
            ->result();
    }

    /** Recherche une série par nom et (optionnellement) par genre */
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
            $sql .= "
                AND tvshow.id IN (
                    SELECT tvshow_genre.tvShowId
                    FROM tvshow_genre
                    JOIN genre ON genre.id = tvshow_genre.genreId
                    WHERE genre.name = ?
                )
            ";
            $params[] = $genre;
        }

        return $this->db->query($sql, $params)->result();
    }

    /** Récupère un utilisateur via email + mot de passe (à remplacer par une méthode sécurisée) */
    public function getLogin($login, $password)
    {
        return $this->db
            ->get_where('user', ['email' => $login, 'password' => $password])
            ->result(); // Mot de passe non sécurisé ici
    }
}
