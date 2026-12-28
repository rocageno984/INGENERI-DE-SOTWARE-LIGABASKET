<?php

class Matches extends Controller {
    private $matchModel;
    private $teamModel;
    private $playerModel;
    private $playerStatsModel;

    public function __construct() {
        $this->matchModel = $this->model('Partido');
        $this->teamModel = $this->model('Team');
        $this->playerModel = $this->model('Player');
        $this->playerStatsModel = $this->model('PlayerStats');
    }

    public function index() {
        $allMatches = $this->matchModel->getMatches();
        $scorersByMatch = $this->playerStatsModel->getScorersGroupedByMatches();
        $now = date('Y-m-d H:i:s');
        
        $upcomingMatches = [];
        $pastMatches = [];

        foreach ($allMatches as $match) {
            $match->scorers = $scorersByMatch[(int)$match->id] ?? [];
            if ($match->fecha_partido >= $now) {
                $upcomingMatches[] = $match;
            } else {
                $pastMatches[] = $match;
            }
        }

        // Calendar month/year navigation parameters (month 1-12, year 2000-2100)
        $calendarMonth = isset($_GET['month']) && ctype_digit((string)$_GET['month']) ? (int)$_GET['month'] : (int)date('n');
        $calendarYear = isset($_GET['year']) && ctype_digit((string)$_GET['year']) ? (int)$_GET['year'] : (int)date('Y');

        if ($calendarMonth < 1 || $calendarMonth > 12) {
            $calendarMonth = (int)date('n');
        }
        if ($calendarYear < 2000 || $calendarYear > 2100) {
            $calendarYear = (int)date('Y');
        }

        $activeTab = 'upcoming';
        if (isset($_GET['tab']) && in_array($_GET['tab'], ['upcoming', 'past', 'calendar_view'], true)) {
            $activeTab = $_GET['tab'];
        } elseif (isset($_GET['month']) || isset($_GET['year'])) {
            $activeTab = 'calendar_view';
        }

        $data = [
            'title' => 'Calendario de Partidos',
            'upcomingMatches' => array_reverse($upcomingMatches), // Show soonest first
            'pastMatches' => $pastMatches, // Show recent first
            'allMatches' => $allMatches,
            'calendarMonth' => $calendarMonth,
            'calendarYear' => $calendarYear,
            'activeTab' => $activeTab,
            'active' => 'matches'
        ];

        $this->view('matches/index', $data);
    }

    public function add() {
        requireAdmin('matches');

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id_equipo_local' => trim($_POST['id_equipo_local']),
                'id_equipo_visitante' => trim($_POST['id_equipo_visitante']),
                'fecha_partido' => trim($_POST['fecha_partido']),
                'puntos_local' => trim($_POST['puntos_local']),
                'puntos_visitante' => trim($_POST['puntos_visitante']),
                'estado' => trim($_POST['estado']),
                'fase' => trim($_POST['fase']),
                'title' => 'Programar Partido',
                'active' => 'matches',
                'errors' => []
            ];

            // Validation
            if (empty($data['id_equipo_local'])) $data['errors']['id_equipo_local'] = 'Seleccione equipo local.';
            if (empty($data['id_equipo_visitante'])) $data['errors']['id_equipo_visitante'] = 'Seleccione equipo visitante.';
            if ($data['id_equipo_local'] == $data['id_equipo_visitante']) {
                $data['errors']['id_equipo_visitante'] = 'Los equipos no pueden ser iguales.';
            }
            if (empty($data['fecha_partido'])) $data['errors']['fecha_partido'] = 'Seleccione fecha.';

            if (empty($data['errors'])) {
                if ($this->matchModel->addMatch($data)) {
                    flash('match_message', 'Partido programado correctamente');
                    redirect('matches');
                } else {
                    die('Algo salió mal.');
                }
            } else {
                $data['teams'] = $this->teamModel->getTeams();
                $this->view('matches/add', $data);
            }
        } else {
            $teams = $this->teamModel->getTeams();
            $data = [
                'id_equipo_local' => '',
                'id_equipo_visitante' => '',
                'fecha_partido' => '',
                'puntos_local' => 0,
                'puntos_visitante' => 0,
                'estado' => 'Programado',
                'fase' => 'Regular',
                'teams' => $teams,
                'title' => 'Programar Partido',
                'active' => 'matches',
                'errors' => []
            ];

            $this->view('matches/add', $data);
        }
    }

    public function edit($id = null) {
        requireAdmin('matches');

        if (empty($id)) {
            redirect('matches');
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id' => $id,
                'id_equipo_local' => trim($_POST['id_equipo_local']),
                'id_equipo_visitante' => trim($_POST['id_equipo_visitante']),
                'fecha_partido' => trim($_POST['fecha_partido']),
                'puntos_local' => trim($_POST['puntos_local']),
                'puntos_visitante' => trim($_POST['puntos_visitante']),
                'estado' => trim($_POST['estado']),
                'fase' => trim($_POST['fase']),
                'title' => 'Editar Partido',
                'active' => 'matches',
                'errors' => []
            ];

            if (empty($data['errors'])) {
                if ($this->matchModel->updateMatch($data)) {
                    flash('match_message', 'Partido actualizado');
                    redirect('matches');
                } else {
                    die('Algo salió mal.');
                }
            } else {
                $data['teams'] = $this->teamModel->getTeams();
                $this->view('matches/edit', $data);
            }
        } else {
            $match = $this->matchModel->getMatchById($id);
            if (!$match) {
                flash('match_message', 'Partido no encontrado.', 'warning');
                redirect('matches');
            }
            $teams = $this->teamModel->getTeams();

            $data = [
                'id' => $id,
                'id_equipo_local' => $match->id_equipo_local,
                'id_equipo_visitante' => $match->id_equipo_visitante,
                'fecha_partido' => date('Y-m-d\TH:i', strtotime($match->fecha_partido)),
                'puntos_local' => $match->puntos_local,
                'puntos_visitante' => $match->puntos_visitante,
                'estado' => $match->estado,
                'fase' => $match->fase,
                'teams' => $teams,
                'title' => 'Editar Partido',
                'active' => 'matches',
                'errors' => []
            ];

            $this->view('matches/edit', $data);
        }
    }

    public function delete($id = null) {
        requireAdmin('matches');

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($id)) {
            if ($this->matchModel->deleteMatch($id)) {
                flash('match_message', 'Partido eliminado', 'danger');
                redirect('matches');
            } else {
                die('Algo salió mal.');
            }
        } else {
            redirect('matches');
        }
    }

    public function points($id = null) {
        requireAdmin('matches');

        if (empty($id)) {
            redirect('matches');
        }

        $match = $this->matchModel->getMatchWithTeamsById($id);
        if (!$match) {
            flash('match_message', 'Partido no encontrado.', 'warning');
            redirect('matches');
        }

        $localPlayers = $this->playerModel->getPlayersByTeam($match->id_equipo_local);
        $visitorPlayers = $this->playerModel->getPlayersByTeam($match->id_equipo_visitante);

        $localIds = [];
        foreach ($localPlayers as $p) {
            $localIds[(int)$p->id] = true;
        }
        $visitorIds = [];
        foreach ($visitorPlayers as $p) {
            $visitorIds[(int)$p->id] = true;
        }
        $allowedIds = $localIds + $visitorIds;

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $submitted = (isset($_POST['puntos']) && is_array($_POST['puntos'])) ? $_POST['puntos'] : [];
            $syncScoreboard = !empty($_POST['sync_scoreboard']);

            $pointsToSave = [];
            $errors = [];
            $localTotal = 0;
            $visitorTotal = 0;

            foreach ($allowedIds as $playerId => $_) {
                $raw = isset($submitted[$playerId]) ? trim((string)$submitted[$playerId]) : '0';
                if ($raw === '') {
                    $raw = '0';
                }

                if (!ctype_digit($raw)) {
                    $errors['general'] = 'Los puntos de cada jugador deben ser números enteros mayores o iguales a 0.';
                    $pointsToSave[$playerId] = $raw;
                    continue;
                }

                $pts = (int)$raw;
                $pointsToSave[$playerId] = $pts;

                if (isset($localIds[$playerId])) {
                    $localTotal += $pts;
                } elseif (isset($visitorIds[$playerId])) {
                    $visitorTotal += $pts;
                }
            }

            if (empty($errors)) {
                if ($this->playerStatsModel->saveMatchPlayerPoints($id, $pointsToSave, $syncScoreboard, $localTotal, $visitorTotal)) {
                    $msg = $syncScoreboard
                        ? 'Puntos por jugador y marcador del partido actualizados correctamente'
                        : 'Puntos por jugador guardados correctamente';
                    flash('match_message', $msg);
                    redirect('matches');
                } else {
                    $errors['general'] = 'No se pudieron guardar los puntos del partido. Inténtalo nuevamente.';
                }
            }

            $data = [
                'title' => 'Registrar Puntos por Jugador',
                'active' => 'matches',
                'match' => $match,
                'localPlayers' => $localPlayers,
                'visitorPlayers' => $visitorPlayers,
                'pointsMap' => $pointsToSave,
                'syncScoreboard' => $syncScoreboard,
                'errors' => $errors
            ];

            $this->view('matches/points', $data);
        } else {
            $pointsMap = $this->playerStatsModel->getPointsMapByMatch($id);

            $currentLocalSum = 0;
            foreach ($localPlayers as $p) {
                $currentLocalSum += (int)($pointsMap[(int)$p->id] ?? 0);
            }
            $currentVisitorSum = 0;
            foreach ($visitorPlayers as $p) {
                $currentVisitorSum += (int)($pointsMap[(int)$p->id] ?? 0);
            }

            $hasPlayers = !empty($localPlayers) || !empty($visitorPlayers);
            $scoreboardIsZero = ((int)$match->puntos_local === 0 && (int)$match->puntos_visitante === 0);
            $scoreboardMatchesSum = ($currentLocalSum === (int)$match->puntos_local && $currentVisitorSum === (int)$match->puntos_visitante);
            $defaultSync = $hasPlayers && ($scoreboardIsZero || $scoreboardMatchesSum);

            $data = [
                'title' => 'Registrar Puntos por Jugador',
                'active' => 'matches',
                'match' => $match,
                'localPlayers' => $localPlayers,
                'visitorPlayers' => $visitorPlayers,
                'pointsMap' => $pointsMap,
                'syncScoreboard' => $defaultSync,
                'errors' => []
            ];

            $this->view('matches/points', $data);
        }
    }
}
