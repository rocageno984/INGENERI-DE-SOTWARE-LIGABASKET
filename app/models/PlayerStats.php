<?php

class PlayerStats {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Returns [id_jugador => puntos] for a specific match
    public function getPointsMapByMatch($matchId) {
        $this->db->query('SELECT id_jugador, puntos FROM puntos_jugadores WHERE id_partido = :id_partido');
        $this->db->bind(':id_partido', (int)$matchId, PDO::PARAM_INT);
        $rows = $this->db->resultSet();

        $map = [];
        foreach ($rows as $row) {
            $map[(int)$row->id_jugador] = (int)$row->puntos;
        }
        return $map;
    }

    // Returns scorers (puntos > 0) for a single match
    public function getScorersByMatch($matchId) {
        $this->db->query('SELECT pj.id_partido, pj.id_jugador, pj.puntos,
                                 j.nombre, j.apellido, j.numero_camiseta, j.posicion, j.id_equipo
                          FROM puntos_jugadores pj
                          INNER JOIN jugadores j ON pj.id_jugador = j.id
                          WHERE pj.id_partido = :id_partido AND pj.puntos > 0
                          ORDER BY pj.puntos DESC, j.nombre ASC');
        $this->db->bind(':id_partido', (int)$matchId, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    // Returns scorers grouped by match ID in a single query to avoid N+1 queries
    public function getScorersGroupedByMatches() {
        $this->db->query('SELECT pj.id_partido, pj.id_jugador, pj.puntos,
                                 j.nombre, j.apellido, j.numero_camiseta, j.posicion, j.id_equipo
                          FROM puntos_jugadores pj
                          INNER JOIN jugadores j ON pj.id_jugador = j.id
                          WHERE pj.puntos > 0
                          ORDER BY pj.id_partido ASC, pj.puntos DESC, j.nombre ASC');
        $rows = $this->db->resultSet();

        $grouped = [];
        foreach ($rows as $row) {
            $grouped[(int)$row->id_partido][] = $row;
        }
        return $grouped;
    }

    // Saves player points for a match atomically and optionally updates match scoreboard
    public function saveMatchPlayerPoints($matchId, $pointsByPlayer, $syncScoreboard = false, $localTotal = 0, $visitorTotal = 0) {
        try {
            $this->db->beginTransaction();

            foreach ($pointsByPlayer as $playerId => $puntos) {
                $playerId = (int)$playerId;
                $puntos = (int)$puntos;

                if ($puntos > 0) {
                    $this->db->query('INSERT INTO puntos_jugadores (id_partido, id_jugador, puntos)
                                      VALUES (:id_partido, :id_jugador, :puntos)
                                      ON DUPLICATE KEY UPDATE puntos = VALUES(puntos)');
                    $this->db->bind(':id_partido', (int)$matchId, PDO::PARAM_INT);
                    $this->db->bind(':id_jugador', $playerId, PDO::PARAM_INT);
                    $this->db->bind(':puntos', $puntos, PDO::PARAM_INT);
                    $this->db->execute();
                } else {
                    $this->db->query('DELETE FROM puntos_jugadores
                                      WHERE id_partido = :id_partido AND id_jugador = :id_jugador');
                    $this->db->bind(':id_partido', (int)$matchId, PDO::PARAM_INT);
                    $this->db->bind(':id_jugador', $playerId, PDO::PARAM_INT);
                    $this->db->execute();
                }
            }

            if ($syncScoreboard) {
                $this->db->query('UPDATE partidos
                                  SET puntos_local = :puntos_local,
                                      puntos_visitante = :puntos_visitante
                                  WHERE id = :id_partido');
                $this->db->bind(':id_partido', (int)$matchId, PDO::PARAM_INT);
                $this->db->bind(':puntos_local', (int)$localTotal, PDO::PARAM_INT);
                $this->db->bind(':puntos_visitante', (int)$visitorTotal, PDO::PARAM_INT);
                $this->db->execute();
            }

            $this->db->commit();
            return true;
        } catch (PDOException $e) {
            $this->db->rollBack();
            return false;
        }
    }

    // Top scorers ranking across non-canceled matches
    public function getTopScorers($limit = 30) {
        $this->db->query("
            SELECT
                j.id,
                j.nombre,
                j.apellido,
                j.posicion,
                j.numero_camiseta,
                j.id_equipo,
                e.nombre AS nombre_equipo,
                SUM(pj.puntos) AS total_puntos,
                COUNT(DISTINCT pj.id_partido) AS partidos_jugados,
                ROUND(AVG(pj.puntos), 1) AS promedio_puntos,
                MAX(pj.puntos) AS max_puntos
            FROM puntos_jugadores pj
            INNER JOIN jugadores j ON pj.id_jugador = j.id
            INNER JOIN equipos e ON j.id_equipo = e.id
            INNER JOIN partidos p ON pj.id_partido = p.id
            WHERE pj.puntos > 0 AND p.estado != 'Cancelado'
            GROUP BY j.id, e.nombre
            ORDER BY total_puntos DESC, promedio_puntos DESC, j.nombre ASC
            LIMIT :limit
        ");
        $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }
}
