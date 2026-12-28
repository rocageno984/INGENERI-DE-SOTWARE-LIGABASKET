<?php /* @var array $data */ ?>
<?php require_once '../app/views/layouts/header.php'; ?>
<?php require_once '../app/views/layouts/navbar.php'; ?>

<?php
    $team = $data['team'];
    $standing = $data['standing'];
    $pj = (int)($standing->PJ ?? 0);
    $pg = (int)($standing->PG ?? 0);
    $pp = (int)($standing->PP ?? 0);
    $pf = (int)($standing->PF ?? 0);
    $pc = (int)($standing->PC ?? 0);
    $dif = (int)($standing->DIF ?? 0);
    $pts = (int)($standing->PTS ?? 0);
?>

<div class="team-profile-page">
    <div class="profile-topbar">
        <a href="<?php echo URL_BASE; ?>teams" class="btn-back">
            <i class="fas fa-arrow-left"></i> Volver a Equipos
        </a>
        <div class="profile-topbar-actions">
            <button type="button" class="btn btn-outline btn-sm"
                    onclick='openTacticsModal(<?php echo json_encode($team->nombre); ?>, <?php echo json_encode($data['players']); ?>)'>
                <i class="fas fa-chalkboard-teacher"></i> Ver Táctica
            </button>
            <?php if(isAdmin()): ?>
                <a href="<?php echo URL_BASE; ?>players/add/<?php echo (int)$team->id; ?>" class="btn btn-primary btn-sm">
                    <i class="fas fa-user-plus"></i> Agregar Jugador
                </a>
                <a href="<?php echo URL_BASE; ?>teams/edit/<?php echo (int)$team->id; ?>" class="btn btn-outline btn-sm">
                    <i class="fas fa-edit"></i> Editar Equipo
                </a>
                <form action="<?php echo URL_BASE; ?>teams/delete/<?php echo (int)$team->id; ?>" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este equipo?');" style="display:inline;">
                    <button type="submit" class="btn btn-outline btn-sm btn-danger-outline">
                        <i class="fas fa-trash"></i> Eliminar
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <!-- Team Hero Card -->
    <section class="team-hero">
        <div class="team-hero-main">
            <div class="team-emblem">
                <i class="fas fa-basketball-ball"></i>
            </div>
            <div class="team-hero-info">
                <div class="team-hero-badges">
                    <?php if(!empty($data['rank'])): ?>
                        <span class="rank-pill">
                            <i class="fas fa-trophy"></i> Posición #<?php echo (int)$data['rank']; ?> de <?php echo (int)$data['totalTeams']; ?>
                        </span>
                    <?php endif; ?>
                    <span class="roster-count-pill">
                        <i class="fas fa-users"></i> <?php echo count($data['players']); ?> jugadores
                    </span>
                </div>
                <h1><?php echo htmlspecialchars($team->nombre); ?></h1>
                <div class="team-meta-row">
                    <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($team->ciudad); ?></span>
                    <span><i class="fas fa-user-tie"></i> Entrenador: <strong><?php echo htmlspecialchars($team->nombre_entrenador ?: 'No asignado'); ?></strong></span>
                </div>
            </div>
        </div>

        <?php if(!empty($data['recentForm'])): ?>
            <div class="team-form">
                <span class="form-label">Racha reciente</span>
                <div class="form-pills">
                    <?php foreach($data['recentForm'] as $f): ?>
                        <span class="form-pill form-<?php echo strtolower($f->code); ?>" title="<?php echo htmlspecialchars($f->tooltip); ?>">
                            <?php echo $f->code; ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </section>

    <!-- League Standing Summary KPIs -->
    <section class="team-kpis">
        <div class="kpi-card">
            <span class="kpi-label">PJ</span>
            <strong class="kpi-value"><?php echo $pj; ?></strong>
            <small>Jugados</small>
        </div>
        <div class="kpi-card">
            <span class="kpi-label">PG</span>
            <strong class="kpi-value text-success"><?php echo $pg; ?></strong>
            <small>Ganados</small>
        </div>
        <div class="kpi-card">
            <span class="kpi-label">PP</span>
            <strong class="kpi-value text-danger"><?php echo $pp; ?></strong>
            <small>Perdidos</small>
        </div>
        <div class="kpi-card">
            <span class="kpi-label">PF</span>
            <strong class="kpi-value"><?php echo $pf; ?></strong>
            <small>Pts Favor</small>
        </div>
        <div class="kpi-card">
            <span class="kpi-label">PC</span>
            <strong class="kpi-value"><?php echo $pc; ?></strong>
            <small>Pts Contra</small>
        </div>
        <div class="kpi-card">
            <span class="kpi-label">DIF</span>
            <strong class="kpi-value <?php echo $dif > 0 ? 'text-success' : ($dif < 0 ? 'text-danger' : ''); ?>">
                <?php echo ($dif > 0 ? '+' : '') . $dif; ?>
            </strong>
            <small>Diferencia</small>
        </div>
        <div class="kpi-card kpi-highlight">
            <span class="kpi-label">PTS</span>
            <strong class="kpi-value"><?php echo $pts; ?></strong>
            <small>Tabla FIBA</small>
        </div>
    </section>

    <!-- Section 1: Plantilla Completa -->
    <section class="team-section">
        <div class="section-heading">
            <h2><i class="fas fa-users"></i> Plantilla Completa</h2>
            <?php if(isAdmin()): ?>
                <a href="<?php echo URL_BASE; ?>players/add/<?php echo (int)$team->id; ?>" class="btn btn-outline btn-sm">
                    <i class="fas fa-plus"></i> Nuevo Jugador
                </a>
            <?php endif; ?>
        </div>

        <div class="panel-card">
            <?php if(empty($data['players'])): ?>
                <div class="empty-block">
                    <i class="fas fa-user-slash"></i>
                    <p>Este equipo todavía no tiene jugadores registrados.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="roster-table">
                        <thead>
                            <tr>
                                <th>N°</th>
                                <th>Jugador</th>
                                <th>Posición</th>
                                <th class="text-center">PJ</th>
                                <th class="text-center">MÁX</th>
                                <th class="text-center">PPP</th>
                                <th class="text-center">PTS</th>
                                <?php if(isAdmin()): ?>
                                    <th class="text-center">Acciones</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($data['players'] as $player): ?>
                                <?php $isLeadScorer = ($data['topScorerId'] !== null && (int)$player->id === (int)$data['topScorerId']); ?>
                                <tr class="<?php echo $isLeadScorer ? 'lead-scorer-row' : ''; ?>">
                                    <td><span class="jersey-tag">#<?php echo (int)$player->numero_camiseta; ?></span></td>
                                    <td>
                                        <div class="player-cell">
                                            <strong><?php echo htmlspecialchars($player->nombre . ' ' . $player->apellido); ?></strong>
                                            <?php if($isLeadScorer): ?>
                                                <span class="mvp-chip" title="Máximo anotador del equipo"><i class="fas fa-star"></i> Líder</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td><span class="pos-badge"><?php echo htmlspecialchars($player->posicion); ?></span></td>
                                    <td class="text-center"><?php echo (int)($player->partidos_registrados ?? 0); ?></td>
                                    <td class="text-center"><?php echo (int)($player->max_puntos ?? 0); ?></td>
                                    <td class="text-center"><?php echo number_format((float)($player->promedio_puntos ?? 0), 1); ?></td>
                                    <td class="text-center"><span class="pts-pill"><?php echo (int)($player->total_puntos ?? 0); ?></span></td>
                                    <?php if(isAdmin()): ?>
                                        <td class="text-center">
                                            <div class="row-actions">
                                                <a href="<?php echo URL_BASE; ?>players/edit/<?php echo (int)$player->id; ?>" class="btn-icon-sm" title="Editar jugador">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="<?php echo URL_BASE; ?>players/delete/<?php echo (int)$player->id; ?>" method="POST" onsubmit="return confirm('¿Eliminar jugador?');">
                                                    <button type="submit" class="btn-icon-sm btn-danger" title="Eliminar jugador">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Section 2 & 3: Próximos Partidos y Resultados -->
    <div class="matches-columns">
        <!-- Próximos Partidos -->
        <section class="team-section">
            <div class="section-heading">
                <h2><i class="fas fa-calendar-alt"></i> Próximos Partidos</h2>
                <span class="count-chip"><?php echo count($data['upcomingMatches']); ?></span>
            </div>

            <?php if(empty($data['upcomingMatches'])): ?>
                <div class="panel-card empty-block">
                    <i class="fas fa-calendar-check"></i>
                    <p>No hay próximos partidos programados para este equipo.</p>
                </div>
            <?php else: ?>
                <div class="team-matches-list">
                    <?php foreach($data['upcomingMatches'] as $m): ?>
                        <?php
                            $isLocal = ((int)$m->id_equipo_local === (int)$team->id);
                            $opponentId = $isLocal ? (int)$m->id_equipo_visitante : (int)$m->id_equipo_local;
                            $opponentName = $isLocal ? $m->equipo_visitante : $m->equipo_local;
                            $statusSlug = strtolower($m->estado);
                        ?>
                        <article class="team-match-item">
                            <div class="tm-header">
                                <span class="tm-date">
                                    <i class="far fa-clock"></i> <?php echo date('d/m/Y H:i', strtotime($m->fecha_partido)); ?>
                                </span>
                                <div class="tm-badges">
                                    <span class="tm-phase"><?php echo htmlspecialchars($m->fase ?? 'Regular'); ?></span>
                                    <span class="tm-status <?php echo $statusSlug; ?>"><?php echo htmlspecialchars($m->estado); ?></span>
                                </div>
                            </div>

                            <div class="tm-body">
                                <span class="venue-badge <?php echo $isLocal ? 'venue-local' : 'venue-visitor'; ?>">
                                    <?php echo $isLocal ? 'Local' : 'Visitante'; ?>
                                </span>
                                <div class="tm-versus">
                                    <span class="vs-label">vs</span>
                                    <a href="<?php echo URL_BASE; ?>teams/show/<?php echo $opponentId; ?>" class="opponent-link">
                                        <?php echo htmlspecialchars($opponentName); ?>
                                    </a>
                                </div>
                                <?php if(strtolower($m->estado) === 'en curso'): ?>
                                    <span class="tm-live-score"><?php echo (int)$m->puntos_local . ' - ' . (int)$m->puntos_visitante; ?></span>
                                <?php endif; ?>
                            </div>

                            <?php if(isAdmin()): ?>
                                <div class="tm-admin-links">
                                    <a href="<?php echo URL_BASE; ?>matches/points/<?php echo (int)$m->id; ?>"><i class="fas fa-basketball-ball"></i> Puntos</a>
                                    <a href="<?php echo URL_BASE; ?>matches/edit/<?php echo (int)$m->id; ?>"><i class="fas fa-edit"></i> Editar</a>
                                </div>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <!-- Resultados -->
        <section class="team-section">
            <div class="section-heading">
                <h2><i class="fas fa-history"></i> Resultados</h2>
                <span class="count-chip"><?php echo count($data['resultsMatches']); ?></span>
            </div>

            <?php if(empty($data['resultsMatches'])): ?>
                <div class="panel-card empty-block">
                    <i class="fas fa-clipboard-list"></i>
                    <p>Todavía no hay resultados registrados para este equipo.</p>
                </div>
            <?php else: ?>
                <div class="team-matches-list">
                    <?php foreach($data['resultsMatches'] as $m): ?>
                        <?php
                            $isLocal = ((int)$m->id_equipo_local === (int)$team->id);
                            $opponentId = $isLocal ? (int)$m->id_equipo_visitante : (int)$m->id_equipo_local;
                            $opponentName = $isLocal ? $m->equipo_visitante : $m->equipo_local;
                            $teamScore = $isLocal ? (int)$m->puntos_local : (int)$m->puntos_visitante;
                            $oppScore = $isLocal ? (int)$m->puntos_visitante : (int)$m->puntos_local;
                            $isCanceled = (strtolower($m->estado) === 'cancelado');

                            $outcomeClass = 'draw';
                            $outcomeLabel = 'Empate';
                            if ($isCanceled) {
                                $outcomeClass = 'canceled';
                                $outcomeLabel = 'Cancelado';
                            } elseif ($teamScore > $oppScore) {
                                $outcomeClass = 'win';
                                $outcomeLabel = 'Victoria';
                            } elseif ($teamScore < $oppScore) {
                                $outcomeClass = 'loss';
                                $outcomeLabel = 'Derrota';
                            }

                            $teamScorers = [];
                            foreach ($m->scorers as $sc) {
                                if ((int)$sc->id_equipo === (int)$team->id) {
                                    $teamScorers[] = $sc;
                                }
                            }
                        ?>
                        <article class="team-match-item result-<?php echo $outcomeClass; ?>">
                            <div class="tm-header">
                                <span class="tm-date">
                                    <i class="far fa-calendar-alt"></i> <?php echo date('d/m/Y H:i', strtotime($m->fecha_partido)); ?>
                                </span>
                                <div class="tm-badges">
                                    <span class="tm-phase"><?php echo htmlspecialchars($m->fase ?? 'Regular'); ?></span>
                                    <span class="outcome-pill <?php echo $outcomeClass; ?>"><?php echo $outcomeLabel; ?></span>
                                </div>
                            </div>

                            <div class="tm-body">
                                <span class="venue-badge <?php echo $isLocal ? 'venue-local' : 'venue-visitor'; ?>">
                                    <?php echo $isLocal ? 'Local' : 'Visitante'; ?>
                                </span>
                                <div class="tm-versus">
                                    <span class="vs-label">vs</span>
                                    <a href="<?php echo URL_BASE; ?>teams/show/<?php echo $opponentId; ?>" class="opponent-link">
                                        <?php echo htmlspecialchars($opponentName); ?>
                                    </a>
                                </div>
                                <?php if(!$isCanceled): ?>
                                    <span class="tm-final-score">
                                        <strong class="<?php echo $outcomeClass === 'win' ? 'score-win' : ''; ?>"><?php echo $teamScore; ?></strong>
                                        <span>-</span>
                                        <span><?php echo $oppScore; ?></span>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <?php if(!empty($teamScorers)): ?>
                                <div class="tm-scorers">
                                    <?php foreach($teamScorers as $sc): ?>
                                        <span class="tm-scorer-chip">
                                            #<?php echo (int)$sc->numero_camiseta; ?> <?php echo htmlspecialchars($sc->nombre); ?>: <strong><?php echo (int)$sc->puntos; ?> pts</strong>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <?php if(isAdmin()): ?>
                                <div class="tm-admin-links">
                                    <a href="<?php echo URL_BASE; ?>matches/points/<?php echo (int)$m->id; ?>"><i class="fas fa-basketball-ball"></i> Puntos</a>
                                    <a href="<?php echo URL_BASE; ?>matches/edit/<?php echo (int)$m->id; ?>"><i class="fas fa-edit"></i> Editar</a>
                                </div>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</div>

<!-- Modal de Táctica -->
<div id="tacticModal" class="tactic-modal">
    <div class="tactic-modal-content">
        <div class="tactic-modal-header">
            <h2 id="modalTeamName">Táctica del Equipo</h2>
            <button type="button" class="close-modal" onclick="closeTacticsModal()">&times;</button>
        </div>
        <div class="tactic-modal-body">
            <div class="basketball-court">
                <div class="svg-court-wrapper">
                    <?php echo file_get_contents('../public/img/cancha.svg'); ?>
                </div>

                <div id="player-base" class="player-marker" title="Base">
                    <div class="jersey-icon"><i class="fas fa-tshirt"></i><span class="p-num">?</span></div>
                    <span class="p-name">Base</span>
                </div>
                <div id="player-escolta" class="player-marker" title="Escolta">
                    <div class="jersey-icon"><i class="fas fa-tshirt"></i><span class="p-num">?</span></div>
                    <span class="p-name">Escolta</span>
                </div>
                <div id="player-alero" class="player-marker" title="Alero">
                    <div class="jersey-icon"><i class="fas fa-tshirt"></i><span class="p-num">?</span></div>
                    <span class="p-name">Alero</span>
                </div>
                <div id="player-ala-pivot" class="player-marker" title="Ala-Pívot">
                    <div class="jersey-icon"><i class="fas fa-tshirt"></i><span class="p-num">?</span></div>
                    <span class="p-name">Ala-Pívot</span>
                </div>
                <div id="player-pivot" class="player-marker" title="Pívot">
                    <div class="jersey-icon"><i class="fas fa-tshirt"></i><span class="p-num">?</span></div>
                    <span class="p-name">Pívot</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function openTacticsModal(teamName, players) {
    document.getElementById('modalTeamName').innerText = 'Táctica: ' + teamName;
    const modal = document.getElementById('tacticModal');

    const markers = ['base', 'escolta', 'alero', 'ala-pivot', 'pivot'];
    markers.forEach(pos => {
        const marker = document.getElementById('player-' + pos);
        marker.classList.remove('active');
        marker.querySelector('.p-num').innerText = '?';
        marker.querySelector('.p-name').innerText = pos.charAt(0).toUpperCase() + pos.slice(1).replace('-', ' ');
    });

    players.forEach(player => {
        let posKey = player.posicion.toLowerCase()
            .replace('pívot', 'pivot')
            .replace('pivote', 'pivot')
            .replace('ala pívot', 'ala-pivot')
            .replace('ala-pívot', 'ala-pivot');

        const marker = document.getElementById('player-' + posKey);
        if (marker) {
            marker.classList.add('active');
            marker.querySelector('.p-num').innerText = player.numero_camiseta;
            marker.querySelector('.p-name').innerText = player.nombre;
        }
    });

    modal.style.display = 'flex';
    setTimeout(() => modal.classList.add('show'), 10);
}

function closeTacticsModal() {
    const modal = document.getElementById('tacticModal');
    modal.classList.remove('show');
    setTimeout(() => modal.style.display = 'none', 300);
}

window.addEventListener('click', (event) => {
    const modal = document.getElementById('tacticModal');
    if (event.target === modal) {
        closeTacticsModal();
    }
});
</script>

<style>
    .team-profile-page {
        display: flex;
        flex-direction: column;
        gap: 28px;
    }
    .profile-topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }
    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--text-muted);
        font-size: 0.9rem;
    }
    .btn-back:hover { color: var(--primary); }
    .profile-topbar-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .btn-sm { padding: 8px 14px; font-size: 0.82rem; gap: 6px; }
    .btn-danger-outline:hover {
        background: var(--danger);
        border-color: var(--danger);
        color: white;
    }

    /* Hero */
    .team-hero {
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.95), rgba(15, 23, 42, 0.95));
        border: 1px solid rgba(244, 121, 32, 0.2);
        border-radius: 18px;
        padding: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 24px;
        flex-wrap: wrap;
    }
    .team-hero-main {
        display: flex;
        align-items: center;
        gap: 22px;
        flex-wrap: wrap;
    }
    .team-emblem {
        width: 82px;
        height: 82px;
        border-radius: 20px;
        background: rgba(244, 121, 32, 0.14);
        border: 1px solid rgba(244, 121, 32, 0.35);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.4rem;
        flex-shrink: 0;
    }
    .team-hero-badges {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 8px;
    }
    .rank-pill, .roster-count-pill {
        font-size: 0.74rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .rank-pill {
        background: rgba(244, 121, 32, 0.16);
        color: var(--primary);
        border: 1px solid rgba(244, 121, 32, 0.35);
    }
    .roster-count-pill {
        background: rgba(255,255,255,0.05);
        color: var(--text-muted);
    }
    .team-hero-info h1 {
        font-size: 2.1rem;
        line-height: 1.15;
        margin-bottom: 8px;
    }
    .team-meta-row {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
        color: var(--text-muted);
        font-size: 0.92rem;
    }
    .team-meta-row i { color: var(--primary); margin-right: 6px; }
    .team-meta-row strong { color: var(--text); }

    .team-form {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 8px;
    }
    .form-label {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--text-muted);
    }
    .form-pills { display: flex; gap: 6px; }
    .form-pill {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.8rem;
        cursor: default;
    }
    .form-v { background: rgba(16, 185, 129, 0.18); color: var(--success); border: 1px solid rgba(16, 185, 129, 0.4); }
    .form-d { background: rgba(239, 68, 68, 0.18); color: var(--danger); border: 1px solid rgba(239, 68, 68, 0.4); }
    .form-e { background: rgba(148, 163, 184, 0.18); color: var(--text-muted); border: 1px solid rgba(148, 163, 184, 0.35); }

    /* KPIs */
    .team-kpis {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 14px;
    }
    .kpi-card {
        background: var(--surface);
        border: 1px solid rgba(255,255,255,0.05);
        border-radius: 14px;
        padding: 16px 12px;
        text-align: center;
        display: flex;
        flex-direction: column;
        gap: 2px;
    }
    .kpi-card.kpi-highlight {
        border-color: rgba(244, 121, 32, 0.4);
        background: rgba(244, 121, 32, 0.08);
    }
    .kpi-label {
        font-size: 0.72rem;
        font-weight: 700;
        color: var(--text-muted);
        letter-spacing: 1px;
    }
    .kpi-value {
        font-size: 1.65rem;
        font-weight: 800;
        color: var(--text);
    }
    .kpi-highlight .kpi-value { color: var(--primary); }
    .kpi-card small { font-size: 0.72rem; color: var(--text-muted); }
    .text-success { color: var(--success) !important; }
    .text-danger { color: var(--danger) !important; }

    /* Sections */
    .team-section {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }
    .section-heading h2 {
        font-size: 1.25rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .section-heading h2 i { color: var(--primary); }
    .count-chip {
        background: rgba(255,255,255,0.06);
        color: var(--text-muted);
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 700;
    }
    .panel-card {
        background: var(--surface);
        border: 1px solid rgba(255,255,255,0.05);
        border-radius: var(--radius);
        overflow: hidden;
    }
    .table-responsive { overflow-x: auto; }
    .roster-table {
        width: 100%;
        border-collapse: collapse;
    }
    .roster-table th, .roster-table td {
        padding: 14px 16px;
        text-align: left;
    }
    .roster-table th {
        background: rgba(255,255,255,0.02);
        color: var(--text-muted);
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-bottom: 1px solid rgba(255,255,255,0.06);
    }
    .roster-table tr { border-bottom: 1px solid rgba(255,255,255,0.04); }
    .roster-table tr:last-child { border-bottom: none; }
    .roster-table tr.lead-scorer-row { background: rgba(244, 121, 32, 0.04); }
    .text-center { text-align: center !important; }

    .jersey-tag {
        background: rgba(244, 121, 32, 0.14);
        color: var(--primary);
        font-weight: 800;
        padding: 4px 9px;
        border-radius: 8px;
        font-size: 0.82rem;
    }
    .player-cell {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .mvp-chip {
        background: rgba(241, 196, 15, 0.16);
        color: var(--accent);
        border: 1px solid rgba(241, 196, 15, 0.35);
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 0.68rem;
        font-weight: 700;
    }
    .pos-badge {
        background: rgba(255,255,255,0.05);
        padding: 3px 10px;
        border-radius: 6px;
        font-size: 0.82rem;
        color: var(--text-muted);
    }
    .pts-pill {
        font-weight: 800;
        color: var(--primary);
        background: rgba(244, 121, 32, 0.12);
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 0.85rem;
    }
    .row-actions {
        display: inline-flex;
        gap: 8px;
    }
    .btn-icon-sm {
        width: 30px;
        height: 30px;
        border-radius: 6px;
        border: none;
        background: rgba(255,255,255,0.04);
        color: var(--text);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: var(--transition);
    }
    .btn-icon-sm:hover { background: var(--primary); color: white; }
    .btn-icon-sm.btn-danger:hover { background: var(--danger); }

    /* Matches 2 Columns */
    .matches-columns {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        align-items: start;
    }
    .team-matches-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .team-match-item {
        background: var(--surface);
        border: 1px solid rgba(255,255,255,0.05);
        border-radius: var(--radius);
        padding: 18px 20px;
        transition: var(--transition);
    }
    .team-match-item:hover { border-color: rgba(244, 121, 32, 0.45); }
    .team-match-item.result-win { border-left: 3px solid var(--success); }
    .team-match-item.result-loss { border-left: 3px solid var(--danger); }
    .team-match-item.result-draw { border-left: 3px solid var(--text-muted); }

    .tm-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 12px;
        font-size: 0.8rem;
    }
    .tm-date { color: var(--text-muted); }
    .tm-badges { display: flex; gap: 6px; align-items: center; }
    .tm-phase {
        background: rgba(255,255,255,0.05);
        color: var(--text-muted);
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 0.7rem;
        font-weight: 600;
    }
    .tm-status, .outcome-pill {
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
    }
    .tm-status.programado { background: rgba(241, 196, 15, 0.14); color: var(--accent); }
    .tm-status.en { background: rgba(16, 185, 129, 0.15); color: var(--success); }
    .outcome-pill.win { background: rgba(16, 185, 129, 0.15); color: var(--success); }
    .outcome-pill.loss { background: rgba(239, 68, 68, 0.15); color: var(--danger); }
    .outcome-pill.draw, .outcome-pill.canceled { background: rgba(148, 163, 184, 0.15); color: var(--text-muted); }

    .tm-body {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }
    .venue-badge {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        padding: 3px 8px;
        border-radius: 6px;
    }
    .venue-local { background: rgba(244, 121, 32, 0.15); color: var(--primary); }
    .venue-visitor { background: rgba(255,255,255,0.06); color: var(--text-muted); }

    .tm-versus {
        flex: 1;
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 140px;
    }
    .vs-label { color: var(--text-muted); font-size: 0.85rem; }
    .opponent-link {
        font-weight: 700;
        font-size: 1.02rem;
        color: var(--text);
    }
    .opponent-link:hover { color: var(--primary); text-decoration: underline; }

    .tm-final-score, .tm-live-score {
        font-size: 1.25rem;
        font-weight: 800;
        background: rgba(255,255,255,0.03);
        padding: 4px 12px;
        border-radius: 8px;
        color: var(--text);
        display: inline-flex;
        gap: 5px;
    }
    .tm-live-score { color: var(--success); }
    .score-win { color: var(--primary); }

    .tm-scorers {
        margin-top: 12px;
        padding-top: 10px;
        border-top: 1px dashed rgba(255,255,255,0.07);
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }
    .tm-scorer-chip {
        font-size: 0.75rem;
        background: rgba(255,255,255,0.03);
        padding: 3px 8px;
        border-radius: 6px;
        color: var(--text-muted);
    }
    .tm-scorer-chip strong { color: var(--primary); }

    .tm-admin-links {
        margin-top: 12px;
        padding-top: 10px;
        border-top: 1px solid rgba(255,255,255,0.05);
        display: flex;
        gap: 16px;
        font-size: 0.8rem;
    }
    .tm-admin-links a {
        color: var(--text-muted);
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .tm-admin-links a:hover { color: var(--primary); }

    .empty-block {
        text-align: center;
        padding: 42px 20px;
        color: var(--text-muted);
    }
    .empty-block i {
        font-size: 2.3rem;
        opacity: 0.2;
        display: block;
        margin-bottom: 10px;
    }

    /* Tactic Modal (consistent with teams/index.php) */
    .tactic-modal {
        display: none;
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0,0,0,0.85);
        backdrop-filter: blur(10px);
        z-index: 1000;
        justify-content: center;
        align-items: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    .tactic-modal.show { opacity: 1; }
    .tactic-modal-content {
        background: #0f172a;
        width: 95%;
        max-width: 800px;
        border-radius: 24px;
        padding: 20px;
        border: 1px solid rgba(244, 121, 32, 0.2);
        transform: scale(0.9);
        transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    }
    .tactic-modal.show .tactic-modal-content { transform: scale(1); }
    .tactic-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }
    .tactic-modal-header h2 { color: #fff; font-size: 1.2rem; }
    .close-modal {
        background: none;
        border: none;
        color: rgba(255,255,255,0.5);
        font-size: 2rem;
        cursor: pointer;
    }
    .basketball-court {
        width: 100%;
        aspect-ratio: 1 / 1.1;
        background: #0b1121;
        border: 1px solid rgba(255,255,255,0.05);
        border-radius: 12px;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .svg-court-wrapper {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 10px;
    }
    .svg-court-wrapper svg { width: 100%; height: 100%; }
    .svg-court-wrapper svg path,
    .svg-court-wrapper svg circle,
    .svg-court-wrapper svg rect,
    .svg-court-wrapper svg line {
        stroke: rgba(244, 121, 32, 0.4) !important;
        fill: transparent !important;
        stroke-width: 1.5px !important;
    }
    .player-marker {
        position: absolute;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 5px;
        transition: all 0.5s ease;
        opacity: 0.2;
        z-index: 5;
    }
    .player-marker.active { opacity: 1; transform: scale(1.1); }
    .jersey-icon {
        position: relative;
        font-size: 2.2rem;
        color: var(--primary);
        filter: drop-shadow(0 0 10px rgba(244, 121, 32, 0.3));
    }
    .p-num {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -40%);
        font-size: 0.8rem;
        font-weight: 800;
        color: white;
    }
    .p-name {
        background: rgba(244, 121, 32, 0.9);
        color: white;
        padding: 2px 8px;
        border-radius: 10px;
        font-size: 0.65rem;
        font-weight: 600;
        white-space: nowrap;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }
    #player-base { top: 15%; left: 50%; transform: translateX(-50%); }
    #player-escolta { top: 40%; left: 15%; }
    #player-alero { top: 40%; right: 15%; }
    #player-ala-pivot { bottom: 30%; left: 25%; }
    #player-pivot { bottom: 15%; left: 50%; transform: translateX(-50%); }

    @media (max-width: 960px) {
        .team-kpis { grid-template-columns: repeat(4, 1fr); }
        .matches-columns { grid-template-columns: 1fr; }
    }
    @media (max-width: 560px) {
        .team-kpis { grid-template-columns: repeat(2, 1fr); }
        .team-hero { padding: 20px; }
        .team-hero-info h1 { font-size: 1.6rem; }
        .team-form { align-items: flex-start; }
    }
</style>

<?php require_once '../app/views/layouts/footer.php'; ?>
