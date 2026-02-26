<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="admin-topbar">
    <div>
        <h2 style="font-family:var(--font-heading);font-size:1.5rem;">
            <i class="bi bi-trophy-fill me-2 text-gradient"></i>Tournament Bracket
        </h2>
        <span style="color:var(--text-muted);font-size:0.85rem;">
            <?= $completedMatches ?>/<?= $totalMatches ?> matches completed
        </span>
    </div>
    <div class="d-flex gap-2">
        <?php if (empty($rounds)): ?>
        <form method="post" action="<?= base_url('admin/tournament/generate-bracket') ?>" onsubmit="return confirmAction(this, 'Generate bracket dari tim yang terverifikasi? Proses ini tidak bisa dibatalkan.', 'Generate Bracket')">
            <button type="submit" class="btn-gold">
                <i class="bi bi-diagram-3 me-1"></i> Generate Bracket
            </button>
        </form>
        <?php else: ?>
        <form method="post" action="<?= base_url('admin/tournament/generate-bracket') ?>" onsubmit="return confirmAction(this, 'Re-generate bracket? Semua data pertandingan akan direset dan tidak bisa dikembalikan!', 'Reset Bracket')">
            <button type="submit" class="btn-danger">
                <i class="bi bi-arrow-repeat me-1"></i> Re-Generate
            </button>
        </form>
        <?php endif; ?>
    </div>
</div>

<!-- Tournament Stats -->
<div class="tournament-stats">
    <div class="tournament-stat-card">
        <div class="stat-val"><?= count($verifiedTeams) ?></div>
        <div class="stat-lbl">Qualified Teams</div>
    </div>
    <div class="tournament-stat-card">
        <div class="stat-val" style="color:var(--green);"><?= $completedMatches ?></div>
        <div class="stat-lbl">Completed</div>
    </div>
    <div class="tournament-stat-card">
        <div class="stat-val" style="color:var(--orange);"><?= $totalMatches - $completedMatches ?></div>
        <div class="stat-lbl">Remaining</div>
    </div>
    <div class="tournament-stat-card">
        <div class="stat-val" style="color:var(--gold);"><?= count($rounds) ?></div>
        <div class="stat-lbl">Rounds</div>
    </div>
</div>

<?php if (!empty($rounds)): ?>
<!-- Bracket Visualization -->
<div class="glass-card" style="padding:1rem;">
    <div class="bracket-container">
        <div class="bracket">
            <?php foreach ($rounds as $roundNum => $matches): ?>
            <div class="bracket-round">
                <div class="round-title"><?= $roundNames[$roundNum] ?? "Round $roundNum" ?></div>
                <?php foreach ($matches as $match): ?>
                <div class="match-card <?= $match['status'] === 'completed' ? 'completed' : '' ?>">
                    <div class="match-number">Match #<?= $match['match_number'] ?></div>
                    <div class="match-team <?= ($match['winner_id'] && $match['winner_id'] == $match['team1_id']) ? 'winner' : '' ?>">
                        <span class="team-name">
                            <?php if ($match['team1_id'] && isset($teamNames[$match['team1_id']])): ?>
                                <?= esc($teamNames[$match['team1_id']]['team_name']) ?>
                            <?php else: ?>
                                <span style="color:var(--text-muted);font-style:italic;">TBD</span>
                            <?php endif; ?>
                        </span>
                        <span class="team-score"><?= $match['score_team1'] ?></span>
                    </div>
                    <div class="match-team <?= ($match['winner_id'] && $match['winner_id'] == $match['team2_id']) ? 'winner' : '' ?>">
                        <span class="team-name">
                            <?php if ($match['team2_id'] && isset($teamNames[$match['team2_id']])): ?>
                                <?= esc($teamNames[$match['team2_id']]['team_name']) ?>
                            <?php else: ?>
                                <span style="color:var(--text-muted);font-style:italic;">TBD</span>
                            <?php endif; ?>
                        </span>
                        <span class="team-score"><?= $match['score_team2'] ?></span>
                    </div>

                    <?php if ($match['status'] !== 'completed' && $match['team1_id'] && $match['team2_id']): ?>
                    <div style="padding:0.3rem;text-align:center;">
                        <button class="btn btn-sm btn-outline-light" style="font-size:0.7rem;" data-bs-toggle="modal" data-bs-target="#resultModal"
                            onclick="setResultData(<?= $match['id'] ?>, <?= $match['team1_id'] ?>, '<?= esc($teamNames[$match['team1_id']]['team_name'] ?? 'TBD') ?>', <?= $match['team2_id'] ?>, '<?= esc($teamNames[$match['team2_id']]['team_name'] ?? 'TBD') ?>')">
                            <i class="bi bi-pencil-square me-1"></i>Input Result
                        </button>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Result Modal -->
<div class="modal fade" id="resultModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" style="font-family:var(--font-heading);">
                    <i class="bi bi-pencil-square me-2 text-gradient"></i>Input Match Result
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post" action="<?= base_url('admin/tournament/submit-result') ?>">
                <div class="modal-body">
                    <input type="hidden" name="match_id" id="resultMatchId">

                    <div class="result-team-display">
                        <div class="flex-grow-1" id="resultTeam1Name"></div>
                        <input type="number" name="score_team1" class="form-control form-control-dark" style="max-width:70px;text-align:center;" value="0" min="0">
                    </div>
                    <div class="result-vs">VS</div>
                    <div class="result-team-display">
                        <div class="flex-grow-1" id="resultTeam2Name"></div>
                        <input type="number" name="score_team2" class="form-control form-control-dark" style="max-width:70px;text-align:center;" value="0" min="0">
                    </div>

                    <div class="mt-3">
                        <label class="form-label-glow">Winner</label>
                        <select name="winner_id" class="form-select form-select-dark" required id="resultWinner">
                            <option value="">Select winner...</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-glow">Submit Result</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php else: ?>
<div class="glass-card text-center py-5">
    <i class="bi bi-diagram-3 d-block" style="font-size:4rem;color:var(--text-muted);"></i>
    <h4 class="text-gradient mt-3">Belum Ada Bracket</h4>
    <p class="text-muted">Klik "Generate Bracket" untuk membuat bracket turnamen dari tim yang sudah terverifikasi.</p>
    <p class="text-muted">Tim terverifikasi saat ini: <strong style="color:var(--blue-bright);"><?= count($verifiedTeams) ?></strong></p>
</div>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function setResultData(matchId, team1Id, team1Name, team2Id, team2Name) {
    document.getElementById('resultMatchId').value = matchId;
    document.getElementById('resultTeam1Name').textContent = team1Name;
    document.getElementById('resultTeam2Name').textContent = team2Name;

    const sel = document.getElementById('resultWinner');
    sel.innerHTML = `
        <option value="">Select winner...</option>
        <option value="${team1Id}">${team1Name}</option>
        <option value="${team2Id}">${team2Name}</option>
    `;
}
</script>
<?= $this->endSection() ?>
