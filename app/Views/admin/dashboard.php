<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="admin-topbar">
    <div>
        <h2 style="font-family:var(--font-heading);font-size:1.5rem;">
            <i class="bi bi-speedometer2 me-2 text-gradient"></i>Dashboard
        </h2>
        <span class="admin-info" style="color:var(--text-muted);">Welcome back, <strong><?= session()->get('name') ?></strong></span>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('admin/teams/export') ?>" class="btn-glow btn-sm px-3" style="font-size:0.8rem;">
            <i class="bi bi-download me-1"></i> Export CSV
        </a>
    </div>
</div>

<!-- Notification: Teams Waiting Payment Verification -->
<?php if (($notifWaitingPayment ?? 0) > 0): ?>
<div class="notif-banner animate-fade-down" style="
    background: linear-gradient(135deg, rgba(255,165,0,0.08), rgba(255,215,0,0.05), rgba(255,100,0,0.08));
    border: 1px solid rgba(255,165,0,0.25);
    border-radius: 16px;
    padding: 1.25rem 1.5rem;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1.25rem;
    flex-wrap: wrap;
    position: relative;
    overflow: hidden;
    animation: notif-border-pulse 3s ease-in-out infinite;
">
    <!-- Animated background shimmer -->
    <div style="position:absolute;inset:0;background:linear-gradient(90deg,transparent,rgba(255,215,0,0.03),transparent);background-size:200% 100%;animation:shimmer 3s infinite;pointer-events:none;border-radius:16px;"></div>

    <!-- Bell icon with pulse ring -->
    <div style="position:relative;flex-shrink:0;">
        <div style="
            width:52px;height:52px;
            background:linear-gradient(135deg,rgba(255,165,0,0.2),rgba(255,215,0,0.15));
            border-radius:14px;
            display:flex;align-items:center;justify-content:center;
            border:1px solid rgba(255,165,0,0.3);
        ">
            <i class="bi bi-bell-fill" style="color:#ffa500;font-size:1.4rem;animation:notif-bell-swing 2s ease-in-out infinite;"></i>
        </div>
        <span style="
            position:absolute;top:-4px;right:-4px;
            width:22px;height:22px;
            background:linear-gradient(135deg,#ff4757,#ff6b81);
            border-radius:50%;
            display:flex;align-items:center;justify-content:center;
            font-size:0.65rem;font-weight:800;color:#fff;
            border:2px solid var(--navy-darker);
            animation:notif-count-pulse 2s ease-in-out infinite;
        "><?= $notifWaitingPayment ?></span>
    </div>

    <!-- Content -->
    <div style="flex:1;min-width:200px;position:relative;">
        <div style="font-weight:700;font-size:1rem;color:#ffd700;margin-bottom:0.25rem;font-family:var(--font-heading);letter-spacing:0.5px;">
            🔔 <?= $notifWaitingPayment ?> Tim Menunggu Verifikasi
        </div>
        <div style="color:var(--text-secondary);font-size:0.82rem;line-height:1.4;">
            <?php
            $teamNames = array_map(fn($t) => $t['team_name'], $waitingPaymentTeams ?? []);
            if (!empty($teamNames)) {
                echo '<span style="color:var(--text-primary);font-weight:500;">' . esc(implode('</span>, <span style="color:var(--text-primary);font-weight:500;">', array_slice($teamNames, 0, 3))) . '</span>';
                if (count($teamNames) > 3) echo ' <span style="color:var(--text-muted);">+' . (count($teamNames) - 3) . ' lainnya</span>';
            }
            ?>
        </div>
    </div>

    <!-- CTA Button -->
    <a href="<?= base_url('admin/teams?status=waiting_payment') ?>"
       style="
            background:linear-gradient(135deg,#ffa500,#ff8c00);
            color:#fff;
            padding:0.6rem 1.25rem;
            border-radius:10px;
            font-weight:700;
            font-size:0.8rem;
            text-decoration:none;
            white-space:nowrap;
            display:flex;align-items:center;gap:0.4rem;
            transition:all 0.3s ease;
            box-shadow:0 4px 15px rgba(255,165,0,0.3);
            position:relative;
            font-family:var(--font-heading);
            letter-spacing:0.5px;
       "
       onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 25px rgba(255,165,0,0.5)'"
       onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 15px rgba(255,165,0,0.3)'"
    >
        <i class="bi bi-eye-fill"></i> LIHAT SEMUA
    </a>
</div>
<style>
@keyframes notif-bell-swing {
    0%, 100% { transform: rotate(0deg); }
    10% { transform: rotate(15deg); }
    20% { transform: rotate(-12deg); }
    30% { transform: rotate(8deg); }
    40% { transform: rotate(-5deg); }
    50% { transform: rotate(0deg); }
}
@keyframes notif-border-pulse {
    0%, 100% { border-color: rgba(255,165,0,0.25); }
    50% { border-color: rgba(255,215,0,0.5); }
}
@keyframes notif-count-pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.15); }
}
</style>
<?php endif; ?>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card stat-blue animate-fade-up delay-1">
        <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
        <div class="stat-number"><?= $stats['total'] ?></div>
        <div class="stat-label">Total Registered</div>
    </div>
    <div class="stat-card stat-green animate-fade-up delay-2">
        <div class="stat-icon"><i class="bi bi-check-circle-fill"></i></div>
        <div class="stat-number"><?= $stats['verified'] ?></div>
        <div class="stat-label">Verified</div>
    </div>
    <div class="stat-card stat-gold animate-fade-up delay-3">
        <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
        <div class="stat-number"><?= $stats['pending'] ?></div>
        <div class="stat-label">Pending</div>
    </div>
    <div class="stat-card stat-cyan animate-fade-up delay-4">
        <div class="stat-icon"><i class="bi bi-credit-card"></i></div>
        <div class="stat-number"><?= $stats['waiting_payment'] ?></div>
        <div class="stat-label">Waiting Payment</div>
    </div>
    <div class="stat-card stat-red animate-fade-up delay-5">
        <div class="stat-icon"><i class="bi bi-x-circle-fill"></i></div>
        <div class="stat-number"><?= $stats['rejected'] ?></div>
        <div class="stat-label">Rejected</div>
    </div>
    <div class="stat-card stat-magenta animate-fade-up delay-6">
        <div class="stat-icon"><i class="bi bi-ticket-perforated"></i></div>
        <div class="stat-number"><?= $stats['remaining'] ?></div>
        <div class="stat-label">Remaining Slots</div>
    </div>
</div>

<!-- Slot Tracker -->
<div class="slot-tracker animate-fade-up delay-7">
    <div class="d-flex justify-content-between align-items-center">
        <h5 style="font-family:var(--font-heading);font-size:0.85rem;color:var(--text-secondary);margin:0;">
            REGISTRATION CAPACITY
        </h5>
        <span style="font-family:var(--font-heading);font-size:0.9rem;color:var(--blue-bright);">
            <?= $stats['active'] ?>/100
        </span>
    </div>
    <div class="slot-bar">
        <div class="slot-bar-fill" style="width: <?= round(($stats['active'] / 128) * 100) ?>%;"></div>
    </div>
    <div class="d-flex justify-content-between" style="font-size:0.75rem;color:var(--text-muted);">
        <span><?= $stats['active'] ?> registered</span>
        <span><?= $stats['remaining'] ?> remaining</span>
    </div>
</div>

<div class="row g-4">
    <!-- Quick Actions -->
    <div class="col-lg-4">
        <div class="chart-card animate-fade-left">
            <h5><i class="bi bi-lightning-charge me-1"></i> Quick Actions</h5>
            <div class="quick-actions">
                <a href="<?= base_url('admin/teams') ?>" class="quick-action-btn">
                    <i class="bi bi-people-fill"></i>
                    <span>Teams</span>
                </a>
                <a href="<?= base_url('admin/tournament') ?>" class="quick-action-btn">
                    <i class="bi bi-trophy-fill"></i>
                    <span>Bracket</span>
                </a>
                <a href="<?= base_url('admin/checkin') ?>" class="quick-action-btn">
                    <i class="bi bi-check2-circle"></i>
                    <span>Check-In</span>
                </a>
                <a href="<?= base_url('admin/announcements') ?>" class="quick-action-btn">
                    <i class="bi bi-megaphone-fill"></i>
                    <span>Announce</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Teams -->
    <div class="col-lg-8">
        <div class="chart-card animate-fade-right">
            <h5><i class="bi bi-clock-history me-1"></i> Recent Registrations</h5>
            <?php if (empty($recentTeams)): ?>
                <p class="text-muted text-center py-4">Belum ada tim terdaftar.</p>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table-dark-custom">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Team Name</th>
                            <th>Captain</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentTeams as $team): ?>
                        <tr>
                            <td><span style="font-family:var(--font-mono);color:var(--blue-bright);"><?= esc($team['team_code']) ?></span></td>
                            <td><strong><?= esc($team['team_name']) ?></strong></td>
                            <td><?= esc($team['captain_name']) ?></td>
                            <td>
                                <?php
                                $statusClasses = [
                                    'pending' => 'badge-pending',
                                    'waiting_payment' => 'badge-waiting',
                                    'verified' => 'badge-verified',
                                    'rejected' => 'badge-rejected',
                                    'checked_in' => 'badge-checkedin',
                                ];
                                $cls = $statusClasses[$team['status']] ?? 'badge-pending';
                                ?>
                                <span class="badge-status <?= $cls ?>"><?= esc($team['status']) ?></span>
                            </td>
                            <td style="font-size:0.8rem;color:var(--text-muted);"><?= date('d M H:i', strtotime($team['created_at'])) ?></td>
                            <td>
                                <a href="<?= base_url('admin/teams/view/' . $team['id']) ?>" class="btn btn-sm btn-outline-light" style="font-size:0.75rem;">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
