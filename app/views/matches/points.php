<?php /* @var array $data */ ?>
<?php require_once '../app/views/layouts/header.php'; ?>
<?php require_once '../app/views/layouts/navbar.php'; ?>

<?php $match = $data['match']; ?>

<div class="points-page">
    <div class="points-topbar">
        <a href="<?php echo URL_BASE; ?>matches" class="btn-back">
            <i class="fas fa-arrow-left"></i> Volver a Partidos
        </a>
        <a href="<?php echo URL_BASE; ?>matches/edit/<?php echo (int)$match->id; ?>" class="btn btn-outline btn-sm">
            <i class="fas fa-edit"></i> Editar Datos del Partido
        </a>
    </div>

    <div class="match-banner">
        <div class="banner-meta">
            <span><i class="far fa-calendar-alt"></i> <?php echo date('d/m/Y H:i', strtotime($match->fecha_partido)); ?></span>
            <span class="phase-pill"><?php echo htmlspecialchars($match->fase ?? 'Regular'); ?></span>
            <span class="status-pill <?php echo strtolower($match->estado); ?>"><?php echo htmlspecialchars($match->estado); ?></span>
        </div>

        <div class="banner-scoreboard">
            <div class="banner-team">
                <span class="team-tag">Local</span>
                <h2><?php echo htmlspecialchars($match->equipo_local); ?></h2>
                <div class="score-compare">
                    <span class="official-score" title="Marcador actual en el partido"><?php echo (int)$match->puntos_local; ?></span>
                    <span class="live-sum">Suma jugadores: <strong id="local-total-header">0</strong></span>
                </div>
            </div>

            <div class="banner-vs">VS</div>

            <div class="banner-team visitor">
                <span class="team-tag">Visitante</span>
                <h2><?php echo htmlspecialchars($match->equipo_visitante); ?></h2>
                <div class="score-compare">
                    <span class="official-score" title="Marcador actual en el partido"><?php echo (int)$match->puntos_visitante; ?></span>
                    <span class="live-sum">Suma jugadores: <strong id="visitor-total-header">0</strong></span>
                </div>
            </div>
        </div>
    </div>

    <?php if(!empty($data['errors']['general'])): ?>
        <div class="form-alert-error">
            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($data['errors']['general']); ?>
        </div>
    <?php endif; ?>

    <form action="<?php echo URL_BASE; ?>matches/points/<?php echo (int)$match->id; ?>" method="POST" id="pointsForm">
        <div class="rosters-grid">
            <!-- Local Team Roster -->
            <div class="roster-card">
                <div class="roster-header">
                    <div>
                        <h3><?php echo htmlspecialchars($match->equipo_local); ?></h3>
                        <span class="roster-subtitle">Equipo Local &middot; <?php echo count($data['localPlayers']); ?> jugadores</span>
                    </div>
                    <div class="roster-total-badge">
                        <span id="local-total">0</span> <small>PTS</small>
                    </div>
                </div>

                <?php if(empty($data['localPlayers'])): ?>
                    <div class="roster-empty">
                        <i class="fas fa-user-slash"></i>
                        <p>Este equipo no tiene jugadores registrados.</p>
                        <a href="<?php echo URL_BASE; ?>players/add/<?php echo (int)$match->id_equipo_local; ?>" class="btn btn-outline btn-sm">
                            <i class="fas fa-plus"></i> Agregar Jugador
                        </a>
                    </div>
                <?php else: ?>
                    <div class="roster-list">
                        <?php foreach($data['localPlayers'] as $player): ?>
                            <?php $val = $data['pointsMap'][(int)$player->id] ?? 0; ?>
                            <div class="player-score-row">
                                <div class="player-identity">
                                    <span class="jersey-pill">#<?php echo (int)$player->numero_camiseta; ?></span>
                                    <div>
                                        <strong><?php echo htmlspecialchars($player->nombre . ' ' . $player->apellido); ?></strong>
                                        <span class="player-pos"><?php echo htmlspecialchars($player->posicion); ?></span>
                                    </div>
                                </div>
                                <div class="score-controls">
                                    <button type="button" class="btn-step btn-minus" onclick="adjustPoints(<?php echo (int)$player->id; ?>, -1)" title="Restar 1 punto">-1</button>
                                    <input
                                        type="number"
                                        min="0"
                                        step="1"
                                        name="puntos[<?php echo (int)$player->id; ?>]"
                                        id="pts-<?php echo (int)$player->id; ?>"
                                        data-side="local"
                                        class="points-input"
                                        value="<?php echo htmlspecialchars((string)$val); ?>"
                                        required
                                    >
                                    <button type="button" class="btn-step" onclick="adjustPoints(<?php echo (int)$player->id; ?>, 1)" title="Tiro libre (+1)">+1</button>
                                    <button type="button" class="btn-step" onclick="adjustPoints(<?php echo (int)$player->id; ?>, 2)" title="Doble (+2)">+2</button>
                                    <button type="button" class="btn-step btn-three" onclick="adjustPoints(<?php echo (int)$player->id; ?>, 3)" title="Triple (+3)">+3</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Visitor Team Roster -->
            <div class="roster-card">
                <div class="roster-header">
                    <div>
                        <h3><?php echo htmlspecialchars($match->equipo_visitante); ?></h3>
                        <span class="roster-subtitle">Equipo Visitante &middot; <?php echo count($data['visitorPlayers']); ?> jugadores</span>
                    </div>
                    <div class="roster-total-badge">
                        <span id="visitor-total">0</span> <small>PTS</small>
                    </div>
                </div>

                <?php if(empty($data['visitorPlayers'])): ?>
                    <div class="roster-empty">
                        <i class="fas fa-user-slash"></i>
                        <p>Este equipo no tiene jugadores registrados.</p>
                        <a href="<?php echo URL_BASE; ?>players/add/<?php echo (int)$match->id_equipo_visitante; ?>" class="btn btn-outline btn-sm">
                            <i class="fas fa-plus"></i> Agregar Jugador
                        </a>
                    </div>
                <?php else: ?>
                    <div class="roster-list">
                        <?php foreach($data['visitorPlayers'] as $player): ?>
                            <?php $val = $data['pointsMap'][(int)$player->id] ?? 0; ?>
                            <div class="player-score-row">
                                <div class="player-identity">
                                    <span class="jersey-pill">#<?php echo (int)$player->numero_camiseta; ?></span>
                                    <div>
                                        <strong><?php echo htmlspecialchars($player->nombre . ' ' . $player->apellido); ?></strong>
                                        <span class="player-pos"><?php echo htmlspecialchars($player->posicion); ?></span>
                                    </div>
                                </div>
                                <div class="score-controls">
                                    <button type="button" class="btn-step btn-minus" onclick="adjustPoints(<?php echo (int)$player->id; ?>, -1)" title="Restar 1 punto">-1</button>
                                    <input
                                        type="number"
                                        min="0"
                                        step="1"
                                        name="puntos[<?php echo (int)$player->id; ?>]"
                                        id="pts-<?php echo (int)$player->id; ?>"
                                        data-side="visitor"
                                        class="points-input"
                                        value="<?php echo htmlspecialchars((string)$val); ?>"
                                        required
                                    >
                                    <button type="button" class="btn-step" onclick="adjustPoints(<?php echo (int)$player->id; ?>, 1)" title="Tiro libre (+1)">+1</button>
                                    <button type="button" class="btn-step" onclick="adjustPoints(<?php echo (int)$player->id; ?>, 2)" title="Doble (+2)">+2</button>
                                    <button type="button" class="btn-step btn-three" onclick="adjustPoints(<?php echo (int)$player->id; ?>, 3)" title="Triple (+3)">+3</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="save-bar">
            <label class="sync-option">
                <input type="checkbox" name="sync_scoreboard" value="1" <?php echo !empty($data['syncScoreboard']) ? 'checked' : ''; ?>>
                <span>
                    <strong>Actualizar marcador del partido automáticamente</strong>
                    <small>Sincroniza los puntos totales del partido con la suma de los jugadores (desmarca si solo registras algunos jugadores).</small>
                </span>
            </label>

            <button type="submit" class="btn btn-primary btn-save" <?php echo (empty($data['localPlayers']) && empty($data['visitorPlayers'])) ? 'disabled' : ''; ?>>
                <i class="fas fa-save"></i> Guardar Puntos
            </button>
        </div>
    </form>
</div>

<script>
function recalculateTotals() {
    let localSum = 0;
    let visitorSum = 0;

    document.querySelectorAll('.points-input').forEach(input => {
        const val = Math.max(0, parseInt(input.value, 10) || 0);
        if (input.dataset.side === 'local') {
            localSum += val;
        } else {
            visitorSum += val;
        }
    });

    document.getElementById('local-total').textContent = localSum;
    document.getElementById('local-total-header').textContent = localSum;
    document.getElementById('visitor-total').textContent = visitorSum;
    document.getElementById('visitor-total-header').textContent = visitorSum;
}

function adjustPoints(playerId, delta) {
    const input = document.getElementById('pts-' + playerId);
    if (!input) return;
    const current = parseInt(input.value, 10) || 0;
    input.value = Math.max(0, current + delta);
    recalculateTotals();
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.points-input').forEach(input => {
        input.addEventListener('input', recalculateTotals);
    });
    recalculateTotals();
});
</script>

<style>
    .points-page {
        max-width: 1150px;
        margin: 0 auto;
    }
    .points-topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        gap: 15px;
        flex-wrap: wrap;
    }
    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--text-muted);
        font-size: 0.9rem;
    }
    .btn-back:hover { color: var(--primary); }
    .btn-sm { padding: 8px 14px; font-size: 0.82rem; gap: 6px; }

    .match-banner {
        background: var(--surface);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: var(--radius);
        padding: 24px 28px;
        margin-bottom: 25px;
    }
    .banner-meta {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        flex-wrap: wrap;
        font-size: 0.85rem;
        color: var(--text-muted);
        margin-bottom: 18px;
    }
    .phase-pill, .status-pill {
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
    }
    .phase-pill {
        background: rgba(244, 121, 32, 0.14);
        color: var(--primary);
    }
    .status-pill.programado { background: rgba(241, 196, 15, 0.12); color: var(--accent); }
    .status-pill.en { background: rgba(16, 185, 129, 0.12); color: var(--success); }
    .status-pill.finalizado { background: rgba(255, 255, 255, 0.08); color: var(--text-muted); }
    .status-pill.cancelado { background: rgba(239, 68, 68, 0.15); color: var(--danger); }

    .banner-scoreboard {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        gap: 20px;
    }
    .banner-team {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 4px;
    }
    .banner-team.visitor { align-items: flex-end; text-align: right; }
    .team-tag {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--text-muted);
    }
    .banner-team h2 { font-size: 1.4rem; }
    .score-compare {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 4px;
    }
    .banner-team.visitor .score-compare { flex-direction: row-reverse; }
    .official-score {
        font-size: 1.8rem;
        font-weight: 800;
        color: var(--primary);
        background: rgba(255,255,255,0.03);
        padding: 4px 14px;
        border-radius: 8px;
    }
    .live-sum {
        font-size: 0.82rem;
        color: var(--text-muted);
    }
    .live-sum strong { color: var(--text); }
    .banner-vs {
        font-weight: 800;
        opacity: 0.35;
        font-size: 1rem;
    }

    .form-alert-error {
        background: rgba(239, 68, 68, 0.12);
        border: 1px solid rgba(239, 68, 68, 0.4);
        color: var(--danger);
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 0.9rem;
    }

    .rosters-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        margin-bottom: 25px;
    }
    .roster-card {
        background: var(--surface);
        border: 1px solid rgba(255,255,255,0.05);
        border-radius: var(--radius);
        padding: 22px;
        display: flex;
        flex-direction: column;
    }
    .roster-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 16px;
        margin-bottom: 16px;
        border-bottom: 1px solid rgba(255,255,255,0.06);
    }
    .roster-header h3 { font-size: 1.15rem; }
    .roster-subtitle {
        font-size: 0.78rem;
        color: var(--text-muted);
    }
    .roster-total-badge {
        background: rgba(244, 121, 32, 0.14);
        border: 1px solid rgba(244, 121, 32, 0.35);
        color: var(--primary);
        padding: 6px 14px;
        border-radius: 10px;
        font-weight: 800;
        font-size: 1.15rem;
    }
    .roster-total-badge small {
        font-size: 0.65rem;
        opacity: 0.85;
    }

    .roster-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .player-score-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        background: rgba(255,255,255,0.02);
        border: 1px solid rgba(255,255,255,0.04);
        border-radius: 10px;
        transition: var(--transition);
    }
    .player-score-row:hover {
        border-color: rgba(244, 121, 32, 0.35);
        background: rgba(255,255,255,0.035);
    }
    .player-identity {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }
    .jersey-pill {
        background: rgba(244, 121, 32, 0.14);
        color: var(--primary);
        font-weight: 800;
        font-size: 0.78rem;
        padding: 4px 8px;
        border-radius: 8px;
        min-width: 40px;
        text-align: center;
    }
    .player-identity strong {
        display: block;
        font-size: 0.92rem;
        line-height: 1.25;
    }
    .player-pos {
        font-size: 0.74rem;
        color: var(--text-muted);
    }

    .score-controls {
        display: flex;
        align-items: center;
        gap: 5px;
        flex-shrink: 0;
    }
    .points-input {
        width: 58px;
        text-align: center;
        padding: 6px 4px;
        background: rgba(15, 23, 42, 0.7);
        border: 1px solid rgba(255,255,255,0.12);
        border-radius: 8px;
        color: var(--text);
        font-family: inherit;
        font-weight: 700;
        font-size: 0.95rem;
        outline: none;
    }
    .points-input:focus { border-color: var(--primary); }
    .btn-step {
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.08);
        color: var(--text);
        border-radius: 6px;
        padding: 6px 8px;
        font-size: 0.74rem;
        font-weight: 700;
        cursor: pointer;
        transition: var(--transition);
    }
    .btn-step:hover {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
    }
    .btn-step.btn-minus:hover {
        background: var(--danger);
        border-color: var(--danger);
    }
    .btn-step.btn-three {
        border-color: rgba(244, 121, 32, 0.35);
        color: var(--primary);
    }
    .btn-step.btn-three:hover { color: white; }

    .roster-empty {
        text-align: center;
        padding: 35px 15px;
        color: var(--text-muted);
    }
    .roster-empty i {
        font-size: 2rem;
        opacity: 0.25;
        margin-bottom: 10px;
        display: block;
    }
    .roster-empty p { margin-bottom: 14px; font-size: 0.9rem; }

    .save-bar {
        background: var(--surface);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: var(--radius);
        padding: 20px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }
    .sync-option {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        cursor: pointer;
        flex: 1;
        min-width: 260px;
    }
    .sync-option input[type="checkbox"] {
        margin-top: 4px;
        width: 18px;
        height: 18px;
        accent-color: var(--primary);
        cursor: pointer;
    }
    .sync-option strong {
        display: block;
        font-size: 0.92rem;
        color: var(--text);
    }
    .sync-option small {
        display: block;
        font-size: 0.78rem;
        color: var(--text-muted);
    }
    .btn-save {
        gap: 8px;
        padding: 12px 26px;
        font-size: 0.95rem;
    }
    .btn-save:disabled {
        opacity: 0.45;
        cursor: not-allowed;
        transform: none;
    }

    @media (max-width: 900px) {
        .rosters-grid { grid-template-columns: 1fr; }
        .banner-scoreboard { grid-template-columns: 1fr; text-align: center; }
        .banner-team, .banner-team.visitor { align-items: center; text-align: center; }
        .banner-team.visitor .score-compare { flex-direction: row; }
    }
    @media (max-width: 520px) {
        .player-score-row { flex-direction: column; align-items: flex-start; }
        .score-controls { width: 100%; justify-content: flex-end; }
    }
</style>

<?php require_once '../app/views/layouts/footer.php'; ?>
