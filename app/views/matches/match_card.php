<?php /* @var stdClass $match */ ?>
<div class="match-card <?php echo strtolower($match->estado) == 'finalizado' ? 'finished' : ''; ?>">
    <div class="match-header">
        <span class="match-date"><?php echo date('d/m/Y H:i', strtotime($match->fecha_partido)); ?></span>
        <span class="match-status badge-status <?php echo strtolower($match->estado); ?>">
            <?php echo $match->estado; ?>
        </span>
    </div>
    
    <div class="match-content">
        <?php 
            $isFinished = strtolower($match->estado) == 'finalizado';
            $localWinner = $isFinished && $match->puntos_local > $match->puntos_visitante;
            $visitorWinner = $isFinished && $match->puntos_visitante > $match->puntos_local;
        ?>
        <div class="team-side local <?php echo $localWinner ? 'winner' : ''; ?>">
            <div class="team-meta">
                <a href="<?php echo URL_BASE; ?>teams/show/<?php echo (int)$match->id_equipo_local; ?>" class="team-name team-name-link">
                    <?php echo htmlspecialchars($match->equipo_local); ?>
                </a>
                <?php if($localWinner): ?>
                    <span class="winner-label"><i class="fas fa-crown"></i> GANADOR</span>
                <?php endif; ?>
            </div>
            <span class="team-score"><?php echo $match->puntos_local; ?></span>
        </div>
        
        <div class="match-vs">VS</div>
        
        <div class="team-side visitor <?php echo $visitorWinner ? 'winner' : ''; ?>">
            <span class="team-score"><?php echo $match->puntos_visitante; ?></span>
            <div class="team-meta">
                <a href="<?php echo URL_BASE; ?>teams/show/<?php echo (int)$match->id_equipo_visitante; ?>" class="team-name team-name-link">
                    <?php echo htmlspecialchars($match->equipo_visitante); ?>
                </a>
                <?php if($visitorWinner): ?>
                    <span class="winner-label">GANADOR <i class="fas fa-crown"></i></span>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <?php if(!empty($match->scorers)): ?>
        <?php
            $localScorers = [];
            $visitorScorers = [];
            $topMatchPoints = 0;
            foreach ($match->scorers as $sc) {
                if ((int)$sc->puntos > $topMatchPoints) {
                    $topMatchPoints = (int)$sc->puntos;
                }
                if ((int)$sc->id_equipo === (int)$match->id_equipo_local) {
                    $localScorers[] = $sc;
                } else {
                    $visitorScorers[] = $sc;
                }
            }
        ?>
        <div class="match-scorers">
            <div class="scorers-title">
                <i class="fas fa-basketball-ball"></i> Puntos por Jugador
            </div>
            <div class="scorers-columns">
                <div class="scorers-col">
                    <?php if(empty($localScorers)): ?>
                        <span class="scorers-empty">Sin registro</span>
                    <?php else: ?>
                        <?php foreach($localScorers as $sc): ?>
                            <div class="scorer-item <?php echo ((int)$sc->puntos === $topMatchPoints) ? 'top-scorer' : ''; ?>">
                                <span class="scorer-name">
                                    <span class="scorer-num">#<?php echo (int)$sc->numero_camiseta; ?></span>
                                    <?php echo htmlspecialchars($sc->nombre . ' ' . $sc->apellido); ?>
                                </span>
                                <span class="scorer-pts"><?php echo (int)$sc->puntos; ?> pts</span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <div class="scorers-col visitor">
                    <?php if(empty($visitorScorers)): ?>
                        <span class="scorers-empty">Sin registro</span>
                    <?php else: ?>
                        <?php foreach($visitorScorers as $sc): ?>
                            <div class="scorer-item <?php echo ((int)$sc->puntos === $topMatchPoints) ? 'top-scorer' : ''; ?>">
                                <span class="scorer-name">
                                    <span class="scorer-num">#<?php echo (int)$sc->numero_camiseta; ?></span>
                                    <?php echo htmlspecialchars($sc->nombre . ' ' . $sc->apellido); ?>
                                </span>
                                <span class="scorer-pts"><?php echo (int)$sc->puntos; ?> pts</span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if(isAdmin()): ?>
        <div class="match-footer">
            <a href="<?php echo URL_BASE; ?>matches/points/<?php echo $match->id; ?>" class="btn-text btn-points">
                <i class="fas fa-basketball-ball"></i> Puntos
            </a>
            <a href="<?php echo URL_BASE; ?>matches/edit/<?php echo $match->id; ?>" class="btn-text">
                <i class="fas fa-edit"></i> Editar
            </a>
            <form action="<?php echo URL_BASE; ?>matches/delete/<?php echo $match->id; ?>" method="POST" onsubmit="return confirm('¿Eliminar este partido?');">
                <button type="submit" class="btn-text btn-danger">
                    <i class="fas fa-trash"></i> Eliminar
                </button>
            </form>
        </div>
    <?php endif; ?>
</div>

<style>
    /* Card Component Styles */
    .match-card {
        background: var(--surface);
        border-radius: var(--radius);
        padding: 25px;
        border: 1px solid rgba(255,255,255,0.05);
        transition: var(--transition);
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }
    .match-card:hover {
        border-color: var(--primary);
        transform: translateY(-5px);
    }
    .match-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
        font-size: 0.85rem;
    }
    .match-date {
        color: var(--text-muted);
    }
    .badge-status {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }
    .badge-status.programado { background: rgba(241, 196, 15, 0.1); color: var(--accent); }
    .badge-status.en { background: rgba(16, 185, 129, 0.1); color: var(--success); }
    .badge-status.finalizado { background: rgba(255, 255, 255, 0.05); color: var(--text-muted); }
    
    .match-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 0;
    }
    .team-side {
        display: flex;
        align-items: center;
        gap: 20px;
        flex: 1;
        transition: var(--transition);
        padding: 10px;
        border-radius: 12px;
    }
    .team-side.visitor { justify-content: flex-end; }
    
    .team-meta {
        display: flex;
        flex-direction: column;
    }
    .team-side.visitor .team-meta { text-align: right; }
    
    .team-name {
        font-weight: 700;
        font-size: 1.1rem;
    }
    .team-name-link:hover {
        color: var(--primary);
        text-decoration: underline;
    }
    
    .winner-label {
        font-size: 0.65rem;
        font-weight: 800;
        color: var(--primary);
        letter-spacing: 1px;
        margin-top: 4px;
    }
    
    .team-side.winner .team-name {
        color: var(--primary);
    }
    
    .team-side.winner .team-score {
        border: 2px solid var(--primary);
        color: var(--primary);
        box-shadow: 0 0 15px rgba(244, 121, 32, 0.2);
    }

    .team-score {
        font-size: 2rem;
        font-weight: 800;
        color: var(--primary);
        background: rgba(255,255,255,0.02);
        padding: 10px 15px;
        border-radius: 8px;
        min-width: 60px;
        text-align: center;
    }
    .match-vs {
        padding: 0 20px;
        font-weight: 800;
        opacity: 0.3;
        font-size: 0.9rem;
    }
    .match-footer {
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid rgba(255,255,255,0.05);
        display: flex;
        justify-content: center;
        gap: 30px;
    }
    .btn-text {
        background: none;
        border: none;
        color: var(--text-muted);
        font-size: 0.85rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: var(--transition);
    }
    .btn-text:hover { color: var(--primary); }
    .btn-text.btn-points { color: var(--primary); font-weight: 600; }
    .btn-text.btn-points:hover { color: var(--accent); }
    .btn-text.btn-danger:hover { color: var(--danger); }

    .match-scorers {
        margin-top: 16px;
        padding-top: 14px;
        border-top: 1px dashed rgba(255,255,255,0.08);
    }
    .scorers-title {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--text-muted);
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .scorers-title i { color: var(--primary); }
    .scorers-columns {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }
    .scorers-col {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .scorer-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        font-size: 0.8rem;
        background: rgba(255,255,255,0.025);
        padding: 5px 9px;
        border-radius: 6px;
    }
    .scorer-item.top-scorer {
        border: 1px solid rgba(244, 121, 32, 0.35);
        background: rgba(244, 121, 32, 0.08);
    }
    .scorer-name {
        color: var(--text);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .scorer-num {
        color: var(--text-muted);
        font-weight: 700;
        margin-right: 4px;
    }
    .scorer-pts {
        font-weight: 800;
        color: var(--primary);
        flex-shrink: 0;
    }
    .scorers-empty {
        font-size: 0.76rem;
        color: var(--text-muted);
        font-style: italic;
    }
</style>
