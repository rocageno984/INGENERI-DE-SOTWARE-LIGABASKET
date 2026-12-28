<?php

class Player {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getPlayers() {
        $this->db->query("
            SELECT
                j.*,
                e.nombre AS nombre_equipo,
                COALESCE(SUM(CASE WHEN p.id IS NOT NULL THEN pj.puntos ELSE 0 END), 0) AS total_puntos,
                COUNT(p.id) AS partidos_registrados,
                ROUND(COALESCE(AVG(CASE WHEN p.id IS NOT NULL THEN pj.puntos ELSE NULL END), 0), 1) AS promedio_puntos,
                COALESCE(MAX(CASE WHEN p.id IS NOT NULL THEN pj.puntos ELSE 0 END), 0) AS max_puntos
            FROM jugadores j
            JOIN equipos e ON j.id_equipo = e.id
            LEFT JOIN puntos_jugadores pj ON pj.id_jugador = j.id AND pj.puntos > 0
            LEFT JOIN partidos p ON p.id = pj.id_partido AND p.estado != 'Cancelado'
            GROUP BY j.id, e.nombre
            ORDER BY j.id_equipo, j.nombre ASC
        ");
        return $this->db->resultSet();
    }

    public function getPlayersByTeam($team_id) {
        $this->db->query("
            SELECT
                j.*,
                COALESCE(SUM(CASE WHEN p.id IS NOT NULL THEN pj.puntos ELSE 0 END), 0) AS total_puntos,
                COUNT(p.id) AS partidos_registrados,
                ROUND(COALESCE(AVG(CASE WHEN p.id IS NOT NULL THEN pj.puntos ELSE NULL END), 0), 1) AS promedio_puntos,
                COALESCE(MAX(CASE WHEN p.id IS NOT NULL THEN pj.puntos ELSE 0 END), 0) AS max_puntos
            FROM jugadores j
            LEFT JOIN puntos_jugadores pj ON pj.id_jugador = j.id AND pj.puntos > 0
            LEFT JOIN partidos p ON p.id = pj.id_partido AND p.estado != 'Cancelado'
            WHERE j.id_equipo = :id_equipo
            GROUP BY j.id
            ORDER BY j.numero_camiseta ASC, j.nombre ASC
        ");
        $this->db->bind(':id_equipo', (int)$team_id, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    public function addPlayer($data) {
        $this->db->query('INSERT INTO jugadores (id_equipo, nombre, apellido, posicion, numero_camiseta) 
                          VALUES (:id_equipo, :nombre, :apellido, :posicion, :numero_camiseta)');
        $this->db->bind(':id_equipo', $data['id_equipo']);
        $this->db->bind(':nombre', $data['nombre']);
        $this->db->bind(':apellido', $data['apellido']);
        $this->db->bind(':posicion', $data['posicion']);
        $this->db->bind(':numero_camiseta', $data['numero_camiseta']);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function getPlayerById($id) {
        $this->db->query('SELECT * FROM jugadores WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function updatePlayer($data) {
        $this->db->query('UPDATE jugadores 
                          SET id_equipo = :id_equipo, nombre = :nombre, apellido = :apellido, 
                              posicion = :posicion, numero_camiseta = :numero_camiseta 
                          WHERE id = :id');
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':id_equipo', $data['id_equipo']);
        $this->db->bind(':nombre', $data['nombre']);
        $this->db->bind(':apellido', $data['apellido']);
        $this->db->bind(':posicion', $data['posicion']);
        $this->db->bind(':numero_camiseta', $data['numero_camiseta']);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function deletePlayer($id) {
        $this->db->query('DELETE FROM jugadores WHERE id = :id');
        $this->db->bind(':id', $id);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function getTotalPlayers() {
        $this->db->query('SELECT id FROM jugadores');
        $this->db->execute();
        return $this->db->rowCount();
    }
}
