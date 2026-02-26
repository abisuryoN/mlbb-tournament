<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="admin-topbar">
    <div>
        <h2 style="font-family:var(--font-heading);font-size:1.5rem;">
            <i class="bi bi-people-fill me-2 text-gradient"></i>Team Management
        </h2>
        <span style="color:var(--text-muted);font-size:0.85rem;"><?= count($teams) ?> teams found</span>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('admin/teams/export') ?>" class="btn-glow btn-sm px-3" style="font-size:0.8rem;">
            <i class="bi bi-download me-1"></i> Export CSV
        </a>
    </div>
</div>

<!-- Filters -->
<div class="teams-filters">
    <a href="<?= base_url('admin/teams') ?>" class="filter-btn <?= $currentStatus === 'all' ? 'active' : '' ?>">All (<?= $stats['total'] ?>)</a>
    <a href="<?= base_url('admin/teams?status=pending') ?>" class="filter-btn <?= $currentStatus === 'pending' ? 'active' : '' ?>">Pending (<?= $stats['pending'] ?>)</a>
    <a href="<?= base_url('admin/teams?status=waiting_payment') ?>" class="filter-btn <?= $currentStatus === 'waiting_payment' ? 'active' : '' ?>">Waiting Payment (<?= $stats['waiting_payment'] ?>)</a>
    <a href="<?= base_url('admin/teams?status=verified') ?>" class="filter-btn <?= $currentStatus === 'verified' ? 'active' : '' ?>">Verified (<?= $stats['verified'] ?>)</a>
    <a href="<?= base_url('admin/teams?status=rejected') ?>" class="filter-btn <?= $currentStatus === 'rejected' ? 'active' : '' ?>">Rejected (<?= $stats['rejected'] ?>)</a>
    <a href="<?= base_url('admin/teams?status=checked_in') ?>" class="filter-btn <?= $currentStatus === 'checked_in' ? 'active' : '' ?>">Checked-In (<?= $stats['checked_in'] ?>)</a>
</div>

<!-- Search -->
<div class="mb-3">
    <form method="get" action="<?= base_url('admin/teams') ?>" class="d-flex gap-2">
        <div class="search-box flex-grow-1">
            <i class="bi bi-search"></i>
            <input type="text" name="search" class="form-control form-control-dark" placeholder="Search team name, code, captain, email..." value="<?= esc($currentSearch) ?>">
        </div>
        <?php if ($currentStatus !== 'all'): ?>
        <input type="hidden" name="status" value="<?= esc($currentStatus) ?>">
        <?php endif; ?>
        <button type="submit" class="btn-glow" style="font-size:0.85rem;"><i class="bi bi-search"></i></button>
    </form>
</div>

<!-- Teams Table -->
<div class="glass-card" style="padding:0; overflow:hidden;">
    <div class="table-responsive">
        <table class="table-dark-custom">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Team Name</th>
                    <th>Captain</th>
                    <th>WhatsApp</th>
                    <th>City</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($teams)): ?>
                <tr><td colspan="8" class="text-center py-4 text-muted">Tidak ada data tim.</td></tr>
                <?php else: ?>
                <?php foreach ($teams as $team): ?>
                <tr>
                    <td><span style="font-family:var(--font-mono);color:var(--blue-bright);font-size:0.85rem;"><?= esc($team['team_code']) ?></span></td>
                    <td><strong><?= esc($team['team_name']) ?></strong></td>
                    <td><?= esc($team['captain_name']) ?></td>
                    <td style="font-size:0.85rem;"><?= esc($team['whatsapp']) ?></td>
                    <td style="font-size:0.85rem;"><?= esc($team['city']) ?></td>
                    <td>
                        <?php
                        $statusClasses = ['pending'=>'badge-pending','waiting_payment'=>'badge-waiting','verified'=>'badge-verified','rejected'=>'badge-rejected','checked_in'=>'badge-checkedin'];
                        $cls = $statusClasses[$team['status']] ?? 'badge-pending';
                        ?>
                        <span class="badge-status <?= $cls ?>"><?= str_replace('_',' ',$team['status']) ?></span>
                    </td>
                    <td style="font-size:0.75rem;color:var(--text-muted);"><?= date('d M Y', strtotime($team['created_at'])) ?></td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="<?= base_url('admin/teams/view/'.$team['id']) ?>" class="btn btn-sm btn-outline-light" title="View"><i class="bi bi-eye"></i></a>
                            <?php if ($team['status'] === 'pending' || $team['status'] === 'waiting_payment'): ?>
                            <form method="post" action="<?= base_url('admin/teams/approve/'.$team['id']) ?>" class="d-inline">
                                <button type="submit" class="btn btn-sm btn-success-custom" title="Approve"><i class="bi bi-check-lg"></i></button>
                            </form>
                            <form method="post" action="<?= base_url('admin/teams/reject/'.$team['id']) ?>" class="d-inline">
                                <button type="submit" class="btn btn-sm btn-danger" title="Reject"><i class="bi bi-x-lg"></i></button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Auto-refresh data
// setInterval(() => location.reload(), 30000);
</script>
<?= $this->endSection() ?>
