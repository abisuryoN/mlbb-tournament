<?= $this->extend('layouts/base') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <!-- Team Header -->
    <div class="participant-header animate-fade-up">
        <?php if (!empty($team['team_logo'])): ?>
        <img src="<?= base_url($team['team_logo']) ?>" class="team-logo" alt="Logo <?= esc($team['team_name']) ?>" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
        <div class="team-logo d-none align-items-center justify-content-center" style="width:80px;height:80px;background:var(--navy-mid);border-radius:var(--radius-md);border:2px solid var(--glass-border);">
            <i class="bi bi-people-fill" style="font-size:2rem;color:var(--text-muted);"></i>
        </div>
        <?php else: ?>
        <div class="team-logo d-flex align-items-center justify-content-center" style="width:80px;height:80px;background:var(--navy-mid);border-radius:var(--radius-md);border:2px solid var(--glass-border);">
            <i class="bi bi-people-fill" style="font-size:2rem;color:var(--text-muted);"></i>
        </div>
        <?php endif; ?>
        <div>
            <div class="team-code"><?= esc($team['team_code']) ?></div>
            <div class="team-name text-gradient"><?= esc($team['team_name']) ?></div>
            <div style="font-size:0.85rem;color:var(--text-muted);">Captain: <?= esc($team['captain_name']) ?> | <?= esc($team['city']) ?></div>
        </div>
        <div class="ms-auto">
            <?php
            $sc = ['pending'=>'badge-pending','waiting_payment'=>'badge-waiting','verified'=>'badge-verified','rejected'=>'badge-rejected','checked_in'=>'badge-checkedin'];
            ?>
            <span class="badge-status <?= $sc[$team['status']] ?? '' ?>" style="font-size:0.85rem;padding:0.5rem 1rem;">
                <?= strtoupper(str_replace('_', ' ', $team['status'])) ?>
            </span>
        </div>
    </div>

    <!-- Status Timeline -->
    <div class="status-timeline animate-fade-up delay-2">
        <?php
        $steps = ['pending' => 'Registered', 'waiting_payment' => 'Payment', 'verified' => 'Verified', 'checked_in' => 'Checked In'];
        $statusOrder = array_keys($steps);
        $currentIdx = array_search($team['status'], $statusOrder);
        if ($currentIdx === false) $currentIdx = -1;
        $idx = 0;
        foreach ($steps as $key => $label):
        ?>
            <?php if ($idx > 0): ?>
            <div class="timeline-connector <?= $idx <= $currentIdx ? 'completed' : '' ?>"></div>
            <?php endif; ?>
            <div class="timeline-step <?= $idx < $currentIdx ? 'completed' : ($idx === $currentIdx ? 'active' : '') ?>">
                <div class="timeline-dot"></div>
                <span><?= $label ?></span>
            </div>
        <?php $idx++; endforeach; ?>
    </div>

    <div class="row g-4">
        <!-- Player Roster -->
        <div class="col-lg-7">
            <div class="participant-info-card animate-fade-up delay-3">
                <h5><i class="bi bi-person-badge me-2"></i>Player Roster</h5>
                <div class="table-responsive">
                    <table class="table-dark-custom">
                        <thead>
                            <tr><th>#</th><th>Name</th><th>Nickname</th><th>ML ID</th><th>Role</th><th>Rank</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($players as $i => $p): ?>
                            <tr>
                                <td>
                                    <?php if ($p['is_substitute']): ?>
                                    <span class="badge-status badge-waiting">SUB</span>
                                    <?php else: ?>
                                    <?= $i + 1 ?>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($p['player_name']) ?></td>
                                <td><strong style="color:var(--cyan);"><?= esc($p['nickname']) ?></strong></td>
                                <td style="font-family:var(--font-mono);font-size:0.85rem;"><?= esc($p['ml_id']) ?> (<?= esc($p['server_id']) ?>)</td>
                                <td style="font-size:0.85rem;"><?= esc($p['role']) ?></td>
                                <td style="font-size:0.85rem;"><?= esc($p['current_rank']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Match Schedule -->
            <div class="participant-info-card animate-fade-up delay-4">
                <h5><i class="bi bi-calendar-event me-2"></i>Match Schedule</h5>
                <?php if (empty($matches)): ?>
                <p class="text-muted text-center py-3">Bracket belum di-generate. Jadwal akan muncul setelah bracket dibuat.</p>
                <?php else: ?>
                <?php foreach ($matches as $match): ?>
                <div class="d-flex align-items-center gap-3 py-2" style="border-bottom:1px solid var(--glass-border);">
                    <span style="font-family:var(--font-mono);color:var(--text-muted);font-size:0.8rem;min-width:60px;">Match #<?= $match['match_number'] ?></span>
                    <div class="flex-grow-1">
                        <span class="<?= ($match['winner_id'] == $team['id']) ? 'text-gradient' : '' ?>" style="font-weight:600;">
                            <?= isset($teamNames[$match['team1_id']]) ? esc($teamNames[$match['team1_id']]['team_name']) : 'TBD' ?>
                        </span>
                        <span style="color:var(--text-muted);margin:0 0.5rem;">vs</span>
                        <span class="<?= ($match['winner_id'] == $team['id'] && $match['team2_id'] == $team['id']) ? 'text-gradient' : '' ?>" style="font-weight:600;">
                            <?= isset($teamNames[$match['team2_id']]) ? esc($teamNames[$match['team2_id']]['team_name']) : 'TBD' ?>
                        </span>
                    </div>
                    <div>
                        <?php if ($match['status'] === 'completed'): ?>
                        <span class="badge-status badge-verified"><?= $match['score_team1'] ?>-<?= $match['score_team2'] ?></span>
                        <?php else: ?>
                        <span class="badge-status badge-pending">Upcoming</span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-5">
            <!-- Announcements -->
            <div class="participant-info-card animate-fade-up delay-5">
                <h5><i class="bi bi-megaphone me-2"></i>Announcements</h5>
                <?php if (empty($announcements)): ?>
                <p class="text-muted text-center py-3">Belum ada pengumuman.</p>
                <?php else: ?>
                <?php foreach ($announcements as $ann): ?>
                <div class="announcement-card type-<?= esc($ann['type']) ?>" style="margin-bottom:0.75rem;">
                    <span class="announcement-type-badge type-badge-<?= esc($ann['type']) ?>"><?= esc($ann['type']) ?></span>
                    <h6 class="ann-title mt-1" style="font-size:0.9rem;"><?= esc($ann['title']) ?></h6>
                    <p class="ann-content" style="font-size:0.85rem;"><?= nl2br(esc($ann['content'])) ?></p>
                    <small style="color:var(--text-muted);"><?= date('d M Y H:i', strtotime($ann['created_at'])) ?></small>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Check-in Button -->
            <?php if ($team['status'] === 'verified' && !$team['checked_in']): ?>
            <div class="participant-info-card animate-fade-up delay-6 text-center">
                <h5><i class="bi bi-check2-circle me-2"></i>Check-In</h5>
                <p class="text-muted">Klik tombol di bawah untuk check-in sebelum turnamen.</p>
                <button class="btn-gold px-4" id="checkinBtn" onclick="doCheckin()">
                    <i class="bi bi-check-lg me-1"></i> CHECK-IN NOW
                </button>
                <div id="checkinResult" class="mt-2"></div>
            </div>
            <?php endif; ?>

            <!-- Contact Admin Card -->
            <div class="participant-info-card animate-fade-up delay-7" style="border:1px solid rgba(37,211,102,0.25);background:linear-gradient(135deg,rgba(37,211,102,0.05),rgba(26,35,66,0.6));">
                <h5 style="color:#25d366;border-bottom-color:rgba(37,211,102,0.2);"><i class="bi bi-whatsapp me-2"></i>Hubungi Admin</h5>
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div style="width:50px;height:50px;border-radius:50%;background:rgba(37,211,102,0.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-person-circle" style="font-size:1.5rem;color:#25d366;"></i>
                    </div>
                    <div>
                        <strong style="font-size:1rem;">Abi</strong>
                        <div style="color:var(--text-muted);font-size:0.8rem;">Admin Tournament</div>
                        <div style="color:var(--text-muted);font-size:0.8rem;font-family:var(--font-mono);">085719630624</div>
                    </div>
                </div>
                <?php
                $waNumber = '6285719630624';
                $waText = urlencode("Assalamualaikum Kak Abi,\n\nSaya dari Tim *{$team['team_name']}*\nKapten: *{$team['captain_name']}*\nKode Tim: *{$team['team_code']}*\n\nMohon info mengenai tournament MLBB Ramadhan Cup 2026. Terima kasih! 🙏");
                $waGroupText = urlencode("Assalamualaikum Kak Abi,\n\nSaya *{$team['captain_name']}* dari Tim *{$team['team_name']}* (Kode: {$team['team_code']}).\n\nMohon dimasukkan ke Grup WhatsApp Tournament MLBB Ramadhan Cup 2026.\n\nTerima kasih! 🙏");
                ?>
                <a href="https://wa.me/<?= $waNumber ?>?text=<?= $waText ?>"
                   target="_blank"
                   class="d-block text-center py-2 px-3 mb-2"
                   style="background:linear-gradient(135deg,#25d366,#128c7e);color:#fff;border-radius:10px;font-weight:700;font-size:0.85rem;text-decoration:none;transition:all 0.3s ease;"
                   onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 20px rgba(37,211,102,0.4)'"
                   onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                    <i class="bi bi-whatsapp me-1"></i> Chat Admin
                </a>
                <a href="https://chat.whatsapp.com/Jmv2Lf4YQ500vdVKSWUk3l"
                   target="_blank"
                   class="d-block text-center py-2 px-3"
                   style="background:transparent;color:#25d366;border:1px solid rgba(37,211,102,0.4);border-radius:10px;font-weight:600;font-size:0.85rem;text-decoration:none;transition:all 0.3s ease;"
                   onmouseover="this.style.background='rgba(37,211,102,0.1)';this.style.transform='translateY(-2px)'"
                   onmouseout="this.style.background='transparent';this.style.transform='translateY(0)'">
                    <i class="bi bi-people-fill me-1"></i> Gabung Grup WA Tournament
                </a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function doCheckin() {
    const btn = document.getElementById('checkinBtn');
    const res = document.getElementById('checkinResult');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-esports d-inline-block me-2" style="width:18px;height:18px;border-width:2px;"></span>Processing...';

    fetch('<?= base_url('api/checkin/' . $team['access_token']) ?>', { method: 'POST' })
        .then(r => r.json())
        .then(data => {
            if (data.status === 'success') {
                res.innerHTML = '<div class="alert-esports alert-success mt-2"><i class="bi bi-check-circle-fill me-2"></i>' + data.message + '</div>';
                btn.innerHTML = '<i class="bi bi-check-lg me-1"></i> Checked In!';
                btn.classList.remove('btn-gold');
                btn.style.background = 'var(--green)';
                btn.style.color = '#fff';
            } else {
                res.innerHTML = '<div class="alert-esports alert-danger mt-2"><i class="bi bi-exclamation-triangle me-2"></i>' + data.message + '</div>';
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-check-lg me-1"></i> CHECK-IN NOW';
            }
        })
        .catch(() => {
            res.innerHTML = '<div class="alert-esports alert-danger mt-2">Error. Check-in belum dibuka oleh panitia.</div>';
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-check-lg me-1"></i> CHECK-IN NOW';
        });
}
</script>
<?= $this->endSection() ?>
