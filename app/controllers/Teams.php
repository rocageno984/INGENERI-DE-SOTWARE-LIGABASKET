<?php

class Teams extends Controller {
    private $teamModel;

    public function __construct() {
        $this->teamModel = $this->model('Team');
    }

    public function index() {
        // Get teams
        $teams = $this->teamModel->getTeams();
        
        // Load Player model to get players for each team
        $playerModel = $this->model('Player');
        foreach ($teams as $team) {
            $team->players = $playerModel->getPlayersByTeam($team->id);
        }

        $data = [
            'title' => 'Equipos de la Liga',
            'teams' => $teams,
            'active' => 'teams'
        ];

        $this->view('teams/index', $data);
    }

    public function show($id = null) {
        if (empty($id) || !ctype_digit((string)$id)) {
            redirect('teams');
        }

        $team = $this->teamModel->getTeamById((int)$id);
        if (!$team) {
            flash('team_message', 'Equipo no encontrado.', 'warning');
            redirect('teams');
        }

        $playerModel = $this->model('Player');
        $matchModel = $this->model('Partido');
        $playerStatsModel = $this->model('PlayerStats');

        $players = $playerModel->getPlayersByTeam($team->id);

        // Identify team's leading scorer (if any player has points)
        $topScorerId = null;
        $topScorerPoints = 0;
        foreach ($players as $player) {
            $pts = (int)($player->total_puntos ?? 0);
            if ($pts > $topScorerPoints) {
                $topScorerPoints = $pts;
                $topScorerId = (int)$player->id;
            }
        }

        // Retrieve team standing and league rank
        $standings = $this->teamModel->getStandings();
        $teamStanding = null;
        $teamRank = null;
        foreach ($standings as $idx => $row) {
            if ((int)$row->id === (int)$team->id) {
                $teamStanding = $row;
                $teamRank = $idx + 1;
                break;
            }
        }

        // Retrieve team matches and attach player scorers
        $allTeamMatches = $matchModel->getMatchesByTeam($team->id);
        $scorersByMatch = $playerStatsModel->getScorersGroupedByMatches();

        $upcomingMatches = [];
        $resultsMatches = [];
        $recentForm = [];

        foreach ($allTeamMatches as $match) {
            $match->scorers = $scorersByMatch[(int)$match->id] ?? [];
            $status = strtolower($match->estado);

            if ($status === 'finalizado' || $status === 'cancelado') {
                $resultsMatches[] = $match;

                if ($status === 'finalizado' && count($recentForm) < 5) {
                    $isLocal = ((int)$match->id_equipo_local === (int)$team->id);
                    $teamPts = $isLocal ? (int)$match->puntos_local : (int)$match->puntos_visitante;
                    $oppPts = $isLocal ? (int)$match->puntos_visitante : (int)$match->puntos_local;
                    $oppName = $isLocal ? $match->equipo_visitante : $match->equipo_local;

                    $resultCode = 'E';
                    if ($teamPts > $oppPts) {
                        $resultCode = 'V';
                    } elseif ($teamPts < $oppPts) {
                        $resultCode = 'D';
                    }

                    $recentForm[] = (object)[
                        'code' => $resultCode,
                        'tooltip' => $teamPts . '-' . $oppPts . ' vs ' . $oppName
                    ];
                }
            } else {
                $upcomingMatches[] = $match;
            }
        }

        $data = [
            'title' => $team->nombre,
            'team' => $team,
            'players' => $players,
            'topScorerId' => $topScorerId,
            'standing' => $teamStanding,
            'rank' => $teamRank,
            'totalTeams' => count($standings),
            'upcomingMatches' => array_reverse($upcomingMatches),
            'resultsMatches' => $resultsMatches,
            'recentForm' => array_reverse($recentForm),
            'active' => 'teams'
        ];

        $this->view('teams/show', $data);
    }

    public function add() {
        requireAdmin('teams');

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'nombre' => trim($_POST['nombre']),
                'ciudad' => trim($_POST['ciudad']),
                'nombre_entrenador' => trim($_POST['nombre_entrenador']),
                'title' => 'Agregar Equipo',
                'active' => 'teams',
                'errors' => []
            ];

            // Validate
            if (empty($data['nombre'])) {
                $data['errors']['nombre'] = 'Ingrese el nombre del equipo.';
            }
            if (empty($data['ciudad'])) {
                $data['errors']['ciudad'] = 'Ingrese la ciudad.';
            }

            if (empty($data['errors'])) {
                if ($this->teamModel->addTeam($data)) {
                    flash('team_message', 'Equipo agregado correctamente');
                    redirect('teams');
                } else {
                    die('Algo salió mal.');
                }
            } else {
                $this->view('teams/add', $data);
            }
        } else {
            $data = [
                'nombre' => '',
                'ciudad' => '',
                'nombre_entrenador' => '',
                'title' => 'Agregar Equipo',
                'active' => 'teams',
                'errors' => []
            ];

            $this->view('teams/add', $data);
        }
    }

    public function edit($id = null) {
        requireAdmin('teams');

        if (empty($id)) {
            redirect('teams');
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id' => $id,
                'nombre' => trim($_POST['nombre']),
                'ciudad' => trim($_POST['ciudad']),
                'nombre_entrenador' => trim($_POST['nombre_entrenador']),
                'title' => 'Editar Equipo',
                'active' => 'teams',
                'errors' => []
            ];

            // Validate
            if (empty($data['nombre'])) {
                $data['errors']['nombre'] = 'Ingrese el nombre del equipo.';
            }
            if (empty($data['ciudad'])) {
                $data['errors']['ciudad'] = 'Ingrese la ciudad.';
            }

            if (empty($data['errors'])) {
                if ($this->teamModel->updateTeam($data)) {
                    flash('team_message', 'Equipo actualizado');
                    redirect('teams');
                } else {
                    die('Algo salió mal.');
                }
            } else {
                $this->view('teams/edit', $data);
            }
        } else {
            // Get existing team
            $team = $this->teamModel->getTeamById($id);
            if (!$team) {
                flash('team_message', 'Equipo no encontrado.', 'warning');
                redirect('teams');
            }

            $data = [
                'id' => $id,
                'nombre' => $team->nombre,
                'ciudad' => $team->ciudad,
                'nombre_entrenador' => $team->nombre_entrenador,
                'title' => 'Editar Equipo',
                'active' => 'teams',
                'errors' => []
            ];

            $this->view('teams/edit', $data);
        }
    }

    public function delete($id = null) {
        requireAdmin('teams');

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($id)) {
            if ($this->teamModel->deleteTeam($id)) {
                flash('team_message', 'Equipo eliminado');
                redirect('teams');
            } else {
                die('Algo salió mal.');
            }
        } else {
            redirect('teams');
        }
    }
}
