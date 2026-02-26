<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="admin-topbar">
    <div>
        <h2 style="font-family:var(--font-heading);font-size:1.5rem;">
            <i class="bi bi-check2-circle me-2 text-gradient"></i>Check-In System
        </h2>
    </div>
</div>

<!-- Check-in Toggle -->
<div class="checkin-toggle">
    <div class="d-flex align-items-center justify-content-center gap-3 mb-3">
        <span class="status-indicator <?= $checkinOpen === '1' ? 'open' : 'closed' ?>"></span>
        <h4 style="margin:0; font-family:var(--font-heading);">
            Check-In Status:
            <?php if ($checkinOpen === '1'): ?>
            <span style="color:var(--green);">OPEN</span>
            <?php else: ?>
            <span style="color:var(--red);">CLOSED</span>
            <?php endif; ?>
        </h4>
    </div>
    <form method="post" action="<?= base_url('admin/checkin/toggle') ?>">
        <?php if ($checkinOpen === '1'): ?>
        <button type="submit" class="btn-danger px-4">
            <i class="bi bi-lock me-1"></i> Close Check-In
        </button>
        <?php else: ?>
        <button type="submit" class="btn-success-custom px-4">
            <i class="bi bi-unlock me-1"></i> Open Check-In
        </button>
        <?php endif; ?>
    </form>
</div>

<!-- Team List -->
<div class="glass-card">
    <h5 class="text-gradient mb-3"><i class="bi bi-list-check me-2"></i>Verified Teams (<?= count($teams) ?>)</h5>

    <?php if (empty($teams)): ?>
    <p class="text-muted text-center py-4">Belum ada tim terverifikasi.</p>
    <?php else: ?>
    <?php foreach ($teams as $team): ?>
    <div class="checkin-card <?= $team['checked_in'] ? 'checked' : '' ?>">
        <div class="team-info">
            <span style="font-family:var(--font-mono);color:var(--blue-bright);font-size:0.85rem;min-width:80px;"><?= esc($team['team_code']) ?></span>
            <strong><?= esc($team['team_name']) ?></strong>
            <span style="color:var(--text-muted);font-size:0.85rem;">- <?= esc($team['captain_name']) ?></span>
        </div>
        <div>
            <?php if ($team['checked_in']): ?>
            <span class="badge-status badge-checkedin"><i class="bi bi-check-lg me-1"></i>Checked In</span>
            <?php else: ?>
            <form method="post" action="<?= base_url('admin/checkin/confirm/'.$team['id']) ?>" class="d-inline">
                <button type="submit" class="btn-success-custom btn-sm" style="font-size:0.8rem;">
                    <i class="bi bi-check-lg me-1"></i>Confirm
                </button>
            </form>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
