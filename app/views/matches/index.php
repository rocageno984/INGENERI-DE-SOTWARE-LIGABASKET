<?php /* @var array $data */ ?>
<?php require_once '../app/views/layouts/header.php'; ?>
<?php require_once '../app/views/layouts/navbar.php'; ?>

<?php
    $activeTab = $data['activeTab'] ?? 'upcoming';
    $calMonth = (int)($data['calendarMonth'] ?? date('n'));
    $calYear = (int)($data['calendarYear'] ?? date('Y'));

    $prevMonth = $calMonth === 1 ? 12 : $calMonth - 1;
    $prevYear = $calMonth === 1 ? $calYear - 1 : $calYear;
    $nextMonth = $calMonth === 12 ? 1 : $calMonth + 1;
    $nextYear = $calMonth === 12 ? $calYear + 1 : $calYear;

    $todayYear = (int)date('Y');
    $todayMonth = (int)date('n');
    $todayYmd = date('Y-m-d');

    $monthsSpanish = [
        1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
        5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
        9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
    ];

    $firstDayOfMonth = mktime(0, 0, 0, $calMonth, 1, $calYear);
    $daysInMonth = (int)date('t', $firstDayOfMonth);
    $dayOfWeek = (int)date('w', $firstDayOfMonth);
    $displayMonth = $monthsSpanish[$calMonth] . ' ' . $calYear;

    $allMatches = $data['allMatches'] ?? array_merge($data['upcomingMatches'], $data['pastMatches']);
    $calendarMatchesData = [];
    $initialMonthMatchesCount = 0;
    $currentYmPrefix = sprintf('%04d-%02d', $calYear, $calMonth);

    foreach ($allMatches as $m) {
        $ts = strtotime($m->fecha_partido);
        $ymd = date('Y-m-d', $ts);
        if (strpos($ymd, $currentYmPrefix) === 0) {
            $initialMonthMatchesCount++;
        }
        $calendarMatchesData[] = [
            'id' => (int)$m->id,
            'id_equipo_local' => (int)$m->id_equipo_local,
            'id_equipo_visitante' => (int)$m->id_equipo_visitante,
            'equipo_local' => $m->equipo_local,
            'equipo_visitante' => $m->equipo_visitante,
            'date_ymd' => $ymd,
            'time_hm' => date('H:i', $ts),
            'date_display' => date('d/m/Y H:i', $ts),
            'puntos_local' => (int)$m->puntos_local,
            'puntos_visitante' => (int)$m->puntos_visitante,
            'estado' => $m->estado,
            'fase' => $m->fase ?? 'Regular'
        ];
    }
?>

<div class="page-header">
    <h1><?php echo $data['title']; ?></h1>
    <?php if(isAdmin()): ?>
        <a href="<?php echo URL_BASE; ?>matches/add" class="btn btn-primary">
            <i class="fas fa-plus"></i> Programar Partido
        </a>
    <?php endif; ?>
</div>

<?php flash('match_message'); ?>

<!-- Tabs Navigation -->
<div class="matches-tabs">
    <button type="button" class="tab-btn <?php echo $activeTab === 'upcoming' ? 'active' : ''; ?>" onclick="openTab(event, 'upcoming')">Próximos Partidos</button>
    <button type="button" class="tab-btn <?php echo $activeTab === 'past' ? 'active' : ''; ?>" onclick="openTab(event, 'past')">Resultados Pasados</button>
    <button type="button" class="tab-btn <?php echo $activeTab === 'calendar_view' ? 'active' : ''; ?>" onclick="openTab(event, 'calendar_view')"><i class="fas fa-calendar-alt"></i> Vista de Calendario</button>
</div>

<!-- Tab Content: Upcoming -->
<div id="upcoming" class="tab-content <?php echo $activeTab === 'upcoming' ? 'active' : ''; ?>">
    <div class="matches-list">
        <?php if(empty($data['upcomingMatches'])): ?>
            <div class="empty-state">
                <i class="fas fa-calendar-alt"></i>
                <p>No hay partidos programados para el futuro.</p>
            </div>
        <?php else: ?>
            <?php foreach($data['upcomingMatches'] as $match): ?>
                <?php include 'match_card.php'; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Tab Content: Past -->
<div id="past" class="tab-content <?php echo $activeTab === 'past' ? 'active' : ''; ?>">
    <div class="matches-list">
        <?php if(empty($data['pastMatches'])): ?>
            <div class="empty-state">
                <i class="fas fa-history"></i>
                <p>No hay registros de partidos pasados.</p>
            </div>
        <?php else: ?>
            <?php foreach($data['pastMatches'] as $match): ?>
                <?php include 'match_card.php'; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Tab Content: Calendar View -->
<div id="calendar_view" class="tab-content <?php echo $activeTab === 'calendar_view' ? 'active' : ''; ?>">
    <div class="calendar-wrapper">
        <div class="calendar-header-view">
            <a id="cal-prev-btn"
               class="cal-nav-btn"
               href="<?php echo URL_BASE; ?>matches?tab=calendar_view&month=<?php echo $prevMonth; ?>&year=<?php echo $prevYear; ?>"
               aria-label="Mes anterior">
                <i class="fas fa-chevron-left"></i> <span>Anterior</span>
            </a>

            <div class="calendar-title-group">
                <h3 id="cal-month-title"><?php echo htmlspecialchars($displayMonth); ?></h3>
                <span id="cal-match-count" class="cal-count-pill">
                    <?php echo $initialMonthMatchesCount . ' ' . ($initialMonthMatchesCount === 1 ? 'partido' : 'partidos'); ?>
                </span>
            </div>

            <div class="calendar-nav-right">
                <a id="cal-today-btn"
                   class="cal-nav-btn cal-today-btn <?php echo ($calMonth === $todayMonth && $calYear === $todayYear) ? 'is-current' : ''; ?>"
                   href="<?php echo URL_BASE; ?>matches?tab=calendar_view&month=<?php echo $todayMonth; ?>&year=<?php echo $todayYear; ?>"
                   title="Volver al mes actual">
                    Hoy
                </a>
                <a id="cal-next-btn"
                   class="cal-nav-btn"
                   href="<?php echo URL_BASE; ?>matches?tab=calendar_view&month=<?php echo $nextMonth; ?>&year=<?php echo $nextYear; ?>"
                   aria-label="Mes siguiente">
                    <span>Siguiente</span> <i class="fas fa-chevron-right"></i>
                </a>
            </div>
        </div>

        <div class="calendar-grid-headers">
            <div class="day-name">Dom</div>
            <div class="day-name">Lun</div>
            <div class="day-name">Mar</div>
            <div class="day-name">Mié</div>
            <div class="day-name">Jue</div>
            <div class="day-name">Vie</div>
            <div class="day-name">Sáb</div>
        </div>

        <div id="calendar-days-grid" class="calendar-grid">
            <?php
            for ($i = 0; $i < $dayOfWeek; $i++) {
                echo '<div class="day empty"></div>';
            }

            for ($day = 1; $day <= $daysInMonth; $day++) {
                $currentDate = sprintf('%04d-%02d-%02d', $calYear, $calMonth, $day);
                $dayMatches = [];

                foreach ($calendarMatchesData as $m) {
                    if ($m['date_ymd'] === $currentDate) {
                        $dayMatches[] = $m;
                    }
                }

                $isToday = ($todayYmd === $currentDate);
                echo '<div class="day' . ($isToday ? ' today' : '') . '">';
                echo '<span class="day-number">' . $day . '</span>';

                if (!empty($dayMatches)) {
                    echo '<div class="day-events">';
                    foreach ($dayMatches as $dm) {
                        $statusRaw = strtolower($dm['estado']);
                        $statusClass = 'programado';
                        if (strpos($statusRaw, 'curso') !== false) $statusClass = 'en-curso';
                        elseif ($statusRaw === 'finalizado') $statusClass = 'finalizado';
                        elseif ($statusRaw === 'cancelado') $statusClass = 'cancelado';

                        $scoreText = ($statusClass === 'programado') ? 'vs' : ($dm['puntos_local'] . '-' . $dm['puntos_visitante']);
                        $teamsText = htmlspecialchars($dm['equipo_local'] . ' vs ' . $dm['equipo_visitante'] . ' (' . $dm['estado'] . ')', ENT_QUOTES, 'UTF-8');

                        echo "<button type='button' class='event-mini $statusClass' title='$teamsText' onclick='openCalendarMatchModal(" . (int)$dm['id'] . ")'>";
                        echo "<span class='e-time'>" . htmlspecialchars($dm['time_hm']) . "</span>";
                        echo "<span class='e-score'>" . htmlspecialchars($scoreText) . "</span>";
                        echo "</button>";
                    }
                    echo '</div>';
                }
                echo '</div>';
            }
            ?>
        </div>

        <p id="cal-empty-note" class="cal-empty-note" style="<?php echo $initialMonthMatchesCount > 0 ? 'display:none;' : ''; ?>">
            No hay partidos registrados en <?php echo htmlspecialchars($displayMonth); ?>.
        </p>

        <div class="calendar-legend">
            <span class="legend-item"><span class="dot programado"></span> Programado</span>
            <span class="legend-item"><span class="dot en-curso"></span> En curso</span>
            <span class="legend-item"><span class="dot finalizado"></span> Finalizado</span>
            <span class="legend-item"><span class="dot cancelado"></span> Cancelado</span>
        </div>
    </div>
</div>

<!-- Modal Detalle Rápido del Partido desde Calendario -->
<div id="calendarMatchModal" class="cal-modal">
    <div class="cal-modal-content">
        <div class="cal-modal-header">
            <div>
                <span id="cm-date" class="cm-date"></span>
                <span id="cm-phase" class="cm-phase"></span>
            </div>
            <button type="button" class="close-cal-modal" onclick="closeCalendarMatchModal()">&times;</button>
        </div>
        <div class="cal-modal-body">
            <div class="cm-status-row">
                <span id="cm-status" class="cm-status-badge"></span>
            </div>
            <div class="cm-matchup">
                <a id="cm-local-link" href="#" class="cm-team-name"></a>
                <div class="cm-score-box">
                    <span id="cm-score-local">0</span>
                    <span class="cm-sep">-</span>
                    <span id="cm-score-visitor">0</span>
                </div>
                <a id="cm-visitor-link" href="#" class="cm-team-name"></a>
            </div>
            <?php if(isAdmin()): ?>
                <div class="cm-admin-actions">
                    <a id="cm-points-link" href="#" class="btn btn-primary btn-sm"><i class="fas fa-basketball-ball"></i> Registrar Puntos</a>
                    <a id="cm-edit-link" href="#" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i> Editar Partido</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
const URL_BASE = <?php echo json_encode(URL_BASE); ?>;
const CALENDAR_MATCHES = <?php echo json_encode($calendarMatchesData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE); ?>;
const CALENDAR_TODAY = {
    year: <?php echo $todayYear; ?>,
    month: <?php echo $todayMonth; ?>,
    ymd: <?php echo json_encode($todayYmd); ?>
};
const MONTHS_ES = [
    '', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
    'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
];

let currentCalMonth = <?php echo $calMonth; ?>;
let currentCalYear = <?php echo $calYear; ?>;

function openTab(evt, tabName) {
    const tabcontent = document.getElementsByClassName('tab-content');
    for (let i = 0; i < tabcontent.length; i++) {
        tabcontent[i].classList.remove('active');
    }
    const tablinks = document.getElementsByClassName('tab-btn');
    for (let i = 0; i < tablinks.length; i++) {
        tablinks[i].classList.remove('active');
    }
    document.getElementById(tabName).classList.add('active');
    evt.currentTarget.classList.add('active');

    syncCalendarUrl(tabName, currentCalMonth, currentCalYear);
}

function getPrevMonthYear(month, year) {
    return month === 1 ? { month: 12, year: year - 1 } : { month: month - 1, year: year };
}

function getNextMonthYear(month, year) {
    return month === 12 ? { month: 1, year: year + 1 } : { month: month + 1, year: year };
}

function getStatusClass(estado) {
    const raw = (estado || '').toLowerCase();
    if (raw.includes('curso')) return 'en-curso';
    if (raw === 'finalizado') return 'finalizado';
    if (raw === 'cancelado') return 'cancelado';
    return 'programado';
}

function syncCalendarUrl(tabName, month, year) {
    if (!window.history || typeof window.history.replaceState !== 'function') return;
    const url = new URL(window.location.href);
    if (tabName === 'calendar_view') {
        url.searchParams.set('tab', 'calendar_view');
        url.searchParams.set('month', String(month));
        url.searchParams.set('year', String(year));
    } else {
        url.searchParams.set('tab', tabName);
        url.searchParams.delete('month');
        url.searchParams.delete('year');
    }
    window.history.replaceState(null, '', url.toString());
}

function renderCalendar(month, year, updateUrl = true) {
    currentCalMonth = month;
    currentCalYear = year;

    const label = MONTHS_ES[month] + ' ' + year;
    const prev = getPrevMonthYear(month, year);
    const next = getNextMonthYear(month, year);

    document.getElementById('cal-month-title').textContent = label;
    document.getElementById('cal-prev-btn').href = `${URL_BASE}matches?tab=calendar_view&month=${prev.month}&year=${prev.year}`;
    document.getElementById('cal-next-btn').href = `${URL_BASE}matches?tab=calendar_view&month=${next.month}&year=${next.year}`;

    const todayBtn = document.getElementById('cal-today-btn');
    if (month === CALENDAR_TODAY.month && year === CALENDAR_TODAY.year) {
        todayBtn.classList.add('is-current');
    } else {
        todayBtn.classList.remove('is-current');
    }

    const firstDayOfWeek = new Date(year, month - 1, 1).getDay();
    const daysInMonth = new Date(year, month, 0).getDate();
    const grid = document.getElementById('calendar-days-grid');
    grid.innerHTML = '';

    for (let i = 0; i < firstDayOfWeek; i++) {
        const emptyCell = document.createElement('div');
        emptyCell.className = 'day empty';
        grid.appendChild(emptyCell);
    }

    const monthPadded = String(month).padStart(2, '0');
    let monthMatchesCount = 0;

    for (let day = 1; day <= daysInMonth; day++) {
        const dayPadded = String(day).padStart(2, '0');
        const currentDate = `${year}-${monthPadded}-${dayPadded}`;
        const dayMatches = CALENDAR_MATCHES.filter(m => m.date_ymd === currentDate);
        monthMatchesCount += dayMatches.length;

        const cell = document.createElement('div');
        cell.className = 'day' + (currentDate === CALENDAR_TODAY.ymd ? ' today' : '');

        const numEl = document.createElement('span');
        numEl.className = 'day-number';
        numEl.textContent = day;
        cell.appendChild(numEl);

        if (dayMatches.length > 0) {
            const eventsWrap = document.createElement('div');
            eventsWrap.className = 'day-events';

            dayMatches.forEach(dm => {
                const statusClass = getStatusClass(dm.estado);
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = `event-mini ${statusClass}`;
                btn.title = `${dm.equipo_local} vs ${dm.equipo_visitante} (${dm.estado})`;
                btn.addEventListener('click', () => openCalendarMatchModal(dm.id));

                const timeSpan = document.createElement('span');
                timeSpan.className = 'e-time';
                timeSpan.textContent = dm.time_hm;

                const scoreSpan = document.createElement('span');
                scoreSpan.className = 'e-score';
                scoreSpan.textContent = statusClass === 'programado' ? 'vs' : `${dm.puntos_local}-${dm.puntos_visitante}`;

                btn.appendChild(timeSpan);
                btn.appendChild(scoreSpan);
                eventsWrap.appendChild(btn);
            });

            cell.appendChild(eventsWrap);
        }

        grid.appendChild(cell);
    }

    const countEl = document.getElementById('cal-match-count');
    countEl.textContent = `${monthMatchesCount} ${monthMatchesCount === 1 ? 'partido' : 'partidos'}`;

    const emptyNote = document.getElementById('cal-empty-note');
    if (monthMatchesCount === 0) {
        emptyNote.textContent = `No hay partidos registrados en ${label}.`;
        emptyNote.style.display = 'block';
    } else {
        emptyNote.style.display = 'none';
    }

    if (updateUrl) {
        syncCalendarUrl('calendar_view', month, year);
    }
}

function openCalendarMatchModal(matchId) {
    const match = CALENDAR_MATCHES.find(m => m.id === Number(matchId));
    if (!match) return;

    const statusClass = getStatusClass(match.estado);
    document.getElementById('cm-date').textContent = match.date_display;
    document.getElementById('cm-phase').textContent = match.fase;

    const statusEl = document.getElementById('cm-status');
    statusEl.textContent = match.estado;
    statusEl.className = `cm-status-badge ${statusClass}`;

    const localLink = document.getElementById('cm-local-link');
    localLink.textContent = match.equipo_local;
    localLink.href = `${URL_BASE}teams/show/${match.id_equipo_local}`;

    const visitorLink = document.getElementById('cm-visitor-link');
    visitorLink.textContent = match.equipo_visitante;
    visitorLink.href = `${URL_BASE}teams/show/${match.id_equipo_visitante}`;

    document.getElementById('cm-score-local').textContent = match.puntos_local;
    document.getElementById('cm-score-visitor').textContent = match.puntos_visitante;

    const pointsLink = document.getElementById('cm-points-link');
    const editLink = document.getElementById('cm-edit-link');
    if (pointsLink) pointsLink.href = `${URL_BASE}matches/points/${match.id}`;
    if (editLink) editLink.href = `${URL_BASE}matches/edit/${match.id}`;

    const modal = document.getElementById('calendarMatchModal');
    modal.style.display = 'flex';
    setTimeout(() => modal.classList.add('show'), 10);
}

function closeCalendarMatchModal() {
    const modal = document.getElementById('calendarMatchModal');
    modal.classList.remove('show');
    setTimeout(() => modal.style.display = 'none', 250);
}

document.addEventListener('DOMContentLoaded', () => {
    const prevBtn = document.getElementById('cal-prev-btn');
    const nextBtn = document.getElementById('cal-next-btn');
    const todayBtn = document.getElementById('cal-today-btn');

    if (prevBtn) {
        prevBtn.addEventListener('click', (e) => {
            e.preventDefault();
            const prev = getPrevMonthYear(currentCalMonth, currentCalYear);
            renderCalendar(prev.month, prev.year, true);
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', (e) => {
            e.preventDefault();
            const next = getNextMonthYear(currentCalMonth, currentCalYear);
            renderCalendar(next.month, next.year, true);
        });
    }

    if (todayBtn) {
        todayBtn.addEventListener('click', (e) => {
            e.preventDefault();
            renderCalendar(CALENDAR_TODAY.month, CALENDAR_TODAY.year, true);
        });
    }

    window.addEventListener('click', (event) => {
        const modal = document.getElementById('calendarMatchModal');
        if (event.target === modal) {
            closeCalendarMatchModal();
        }
    });
});
</script>

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }
    
    .matches-tabs {
        display: flex;
        gap: 10px;
        margin-bottom: 30px;
        border-bottom: 1px solid rgba(255,255,255,0.05);
        padding-bottom: 10px;
    }
    .tab-btn {
        background: none;
        border: none;
        color: var(--text-muted);
        padding: 10px 20px;
        font-family: inherit;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        border-radius: 8px;
    }
    .tab-btn:hover {
        background: rgba(255,255,255,0.03);
        color: var(--text);
    }
    .tab-btn.active {
        background: var(--primary);
        color: white;
    }
    
    .tab-content {
        display: none;
    }
    .tab-content.active {
        display: block;
        animation: fadeIn 0.4s ease;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .matches-list {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(450px, 1fr));
        gap: 25px;
    }
    
    .empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 80px 0;
        color: var(--text-muted);
    }
    .empty-state i {
        font-size: 3rem;
        margin-bottom: 20px;
        opacity: 0.2;
    }

    /* Calendar Grid Styles */
    .calendar-wrapper {
        background: var(--surface);
        padding: 30px;
        border-radius: var(--radius);
        border: 1px solid rgba(255,255,255,0.05);
        max-width: 960px;
        margin: 0 auto;
    }
    .calendar-header-view {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }
    .calendar-title-group {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
    }
    .calendar-header-view h3 {
        font-size: 1.5rem;
        color: var(--primary);
        margin: 0;
    }
    .cal-count-pill {
        font-size: 0.75rem;
        color: var(--text-muted);
        background: rgba(255,255,255,0.05);
        padding: 2px 10px;
        border-radius: 999px;
    }
    .calendar-nav-right {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .cal-nav-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        border-radius: 10px;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.08);
        color: var(--text);
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
    }
    .cal-nav-btn:hover {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
    }
    .cal-today-btn.is-current {
        opacity: 0.45;
    }

    .calendar-grid-headers,
    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 10px;
    }
    .calendar-grid-headers {
        margin-bottom: 6px;
    }
    .day-name {
        text-align: center;
        font-weight: 700;
        font-size: 0.8rem;
        color: var(--text-muted);
        text-transform: uppercase;
        padding-bottom: 6px;
    }
    .day {
        min-height: 102px;
        background: rgba(255,255,255,0.02);
        border-radius: 8px;
        padding: 10px;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        border: 1px solid rgba(255,255,255,0.03);
        transition: var(--transition);
    }
    .day:not(.empty):hover {
        background: rgba(255,255,255,0.05);
        border-color: var(--primary);
    }
    .day.today {
        border-color: var(--primary);
        background: rgba(244, 121, 32, 0.07);
    }
    .day.empty {
        background: transparent;
        border: none;
    }
    .day-number {
        font-weight: 600;
        font-size: 0.9rem;
    }
    .day.today .day-number {
        color: var(--primary);
    }
    .day-events {
        display: flex;
        flex-direction: column;
        gap: 4px;
        margin-top: 6px;
    }
    .event-mini {
        width: 100%;
        padding: 4px 6px;
        border-radius: 5px;
        font-size: 0.68rem;
        font-family: inherit;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: white;
        border: none;
        cursor: pointer;
        transition: var(--transition);
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }
    .event-mini:hover {
        transform: translateY(-1px);
        filter: brightness(1.1);
    }
    .event-mini.programado { background: var(--primary); }
    .event-mini.en-curso { background: var(--success); }
    .event-mini.finalizado { background: rgba(255,255,255,0.12); color: var(--text); }
    .event-mini.cancelado { background: rgba(239, 68, 68, 0.75); color: white; }
    
    .e-time {
        font-weight: 700;
        opacity: 0.95;
    }
    .e-score {
        font-weight: 800;
        background: rgba(0,0,0,0.28);
        padding: 1px 5px;
        border-radius: 3px;
    }

    .cal-empty-note {
        text-align: center;
        color: var(--text-muted);
        font-size: 0.88rem;
        margin-top: 18px;
        font-style: italic;
    }

    .calendar-legend {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 20px;
        margin-top: 24px;
        font-size: 0.8rem;
        color: var(--text-muted);
    }
    .legend-item { display: flex; align-items: center; gap: 8px; }
    .dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }
    .dot.programado { background: var(--primary); }
    .dot.en-curso { background: var(--success); }
    .dot.finalizado { background: var(--text-muted); }
    .dot.cancelado { background: var(--danger); }

    /* Calendar Match Quick-Detail Modal */
    .cal-modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.78);
        backdrop-filter: blur(8px);
        z-index: 1000;
        justify-content: center;
        align-items: center;
        opacity: 0;
        transition: opacity 0.25s ease;
    }
    .cal-modal.show { opacity: 1; }
    .cal-modal-content {
        background: var(--surface);
        border: 1px solid rgba(244, 121, 32, 0.25);
        border-radius: 18px;
        width: 92%;
        max-width: 480px;
        padding: 24px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    }
    .cal-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        font-size: 0.85rem;
        color: var(--text-muted);
    }
    .cm-phase {
        margin-left: 8px;
        background: rgba(244, 121, 32, 0.14);
        color: var(--primary);
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
    }
    .close-cal-modal {
        background: none;
        border: none;
        color: var(--text-muted);
        font-size: 1.6rem;
        cursor: pointer;
        line-height: 1;
    }
    .close-cal-modal:hover { color: white; }
    .cm-status-row {
        text-align: center;
        margin-bottom: 14px;
    }
    .cm-status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
    }
    .cm-status-badge.programado { background: rgba(244, 121, 32, 0.16); color: var(--primary); }
    .cm-status-badge.en-curso { background: rgba(16, 185, 129, 0.16); color: var(--success); }
    .cm-status-badge.finalizado { background: rgba(255, 255, 255, 0.08); color: var(--text-muted); }
    .cm-status-badge.cancelado { background: rgba(239, 68, 68, 0.18); color: var(--danger); }

    .cm-matchup {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        gap: 12px;
        text-align: center;
        padding: 14px 0;
    }
    .cm-team-name {
        font-weight: 700;
        font-size: 1.05rem;
        color: var(--text);
    }
    .cm-team-name:hover { color: var(--primary); text-decoration: underline; }
    .cm-score-box {
        font-size: 1.6rem;
        font-weight: 800;
        color: var(--primary);
        background: rgba(255,255,255,0.03);
        padding: 6px 14px;
        border-radius: 10px;
        display: inline-flex;
        gap: 6px;
    }
    .cm-sep { opacity: 0.4; }
    .cm-admin-actions {
        margin-top: 18px;
        padding-top: 16px;
        border-top: 1px solid rgba(255,255,255,0.06);
        display: flex;
        justify-content: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .btn-sm { padding: 8px 14px; font-size: 0.82rem; gap: 6px; }

    @media (max-width: 680px) {
        .matches-list { grid-template-columns: 1fr; }
        .matches-tabs { flex-direction: column; }
        .calendar-wrapper { padding: 16px; }
        .calendar-header-view { justify-content: center; }
        .calendar-grid-headers,
        .calendar-grid { gap: 5px; }
        .day { min-height: 70px; padding: 5px; }
        .day-number { font-size: 0.72rem; }
        .event-mini { font-size: 0.58rem; padding: 3px 4px; }
        .cal-nav-btn span { display: none; }
    }
</style>

<?php require_once '../app/views/layouts/footer.php'; ?>
