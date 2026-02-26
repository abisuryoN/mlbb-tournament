<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="admin-topbar">
    <div>
        <h2 style="font-family:var(--font-heading);font-size:1.5rem;">
            <i class="bi bi-eye me-2 text-gradient"></i>Detail Tim - <?= esc($team['team_name']) ?>
        </h2>
        <span style="color:var(--text-muted);font-size:0.85rem;"><?= esc($team['team_code']) ?></span>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('admin/teams/edit/'.$team['id']) ?>" class="btn-glow btn-sm px-3" style="font-size:0.8rem;">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        <a href="<?= base_url('admin/teams') ?>" class="btn btn-outline-light btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="team-details-card">
            <h5 class="text-gradient mb-3"><i class="bi bi-info-circle me-1"></i> Team Information</h5>
            <table class="w-100" style="font-size:0.9rem;">
                <tr><td class="py-2" style="color:var(--text-muted);width:40%;">Team Code</td><td class="py-2"><strong style="color:var(--blue-bright);font-family:var(--font-mono);"><?= esc($team['team_code']) ?></strong></td></tr>
                <tr><td class="py-2" style="color:var(--text-muted);">Team Name</td><td class="py-2"><strong><?= esc($team['team_name']) ?></strong></td></tr>
                <tr><td class="py-2" style="color:var(--text-muted);">Captain</td><td class="py-2"><?= esc($team['captain_name']) ?></td></tr>
                <tr><td class="py-2" style="color:var(--text-muted);">WhatsApp</td><td class="py-2"><a href="https://wa.me/<?= preg_replace('/[^0-9]/','',$team['whatsapp']) ?>" target="_blank" style="color:var(--green);"><?= esc($team['whatsapp']) ?> <i class="bi bi-whatsapp"></i></a></td></tr>
                <tr><td class="py-2" style="color:var(--text-muted);">Email</td><td class="py-2"><?= esc($team['email']) ?></td></tr>
                <tr><td class="py-2" style="color:var(--text-muted);">City</td><td class="py-2"><?= esc($team['city']) ?></td></tr>
                <tr><td class="py-2" style="color:var(--text-muted);">Status</td><td class="py-2">
                    <?php
                    $sc = ['pending'=>'badge-pending','waiting_payment'=>'badge-waiting','verified'=>'badge-verified','rejected'=>'badge-rejected','checked_in'=>'badge-checkedin'];
                    ?>
                    <span class="badge-status <?= $sc[$team['status']] ?? '' ?>"><?= str_replace('_',' ',$team['status']) ?></span>
                </td></tr>
                <tr><td class="py-2" style="color:var(--text-muted);">Registered</td><td class="py-2"><?= date('d M Y H:i', strtotime($team['created_at'])) ?></td></tr>
            </table>

            <?php if(!empty($team['team_logo'])): ?>
            <div class="mt-3 mb-2">
                <p style="color:var(--text-muted);font-size:0.85rem;margin-bottom:0.5rem;"><i class="bi bi-image me-1"></i>Team Logo</p>
                <img
                    src="<?= base_url($team['team_logo']) ?>"
                    alt="Logo <?= esc($team['team_name']) ?>"
                    style="max-width:120px;border-radius:10px;border:2px solid var(--glass-border);display:block;"
                    onerror="this.onerror=null;this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22120%22 height=%22120%22 fill=%22%23555%22><rect width=%22120%22 height=%22120%22 fill=%22%231a1a3e%22/><text x=%2260%22 y=%2265%22 text-anchor=%22middle%22 fill=%22%23888%22 font-size=%2212%22>No Logo</text></svg>';"
                    loading="lazy">
            </div>
            <?php endif; ?>

            <!-- Actions -->
            <div class="d-flex gap-2 mt-4 flex-wrap">
                <?php if ($team['status'] === 'pending' || $team['status'] === 'waiting_payment'): ?>
                <form method="post" action="<?= base_url('admin/teams/approve/'.$team['id']) ?>">
                    <button class="btn-success-custom"><i class="bi bi-check-lg me-1"></i>Approve</button>
                </form>
                <form method="post" action="<?= base_url('admin/teams/reject/'.$team['id']) ?>">
                    <button class="btn-danger"><i class="bi bi-x-lg me-1"></i>Reject</button>
                </form>
                <?php endif; ?>
                <?php if (!empty($team['payment_proof']) && $team['status'] === 'waiting_payment'): ?>
                <form method="post" action="<?= base_url('admin/teams/verify-payment/'.$team['id']) ?>">
                    <button class="btn-glow" style="font-size:0.85rem;"><i class="bi bi-credit-card me-1"></i>Verify Payment</button>
                </form>
                <?php endif; ?>
                <form method="post" action="<?= base_url('admin/teams/delete/'.$team['id']) ?>" onsubmit="return confirmAction(this, 'Yakin ingin menghapus tim <?= esc($team['team_name']) ?>? Semua data pemain juga akan dihapus.', 'Hapus Tim')">
                    <button class="btn-danger" style="opacity:0.7;"><i class="bi bi-trash me-1"></i>Delete</button>
                </form>
            </div>
        </div>

        <!-- Payment Info -->
        <?php if (!empty($team['payment_method'])): ?>
        <div class="team-details-card">
            <h5 class="text-gradient mb-3"><i class="bi bi-credit-card me-1"></i> Payment Info</h5>
            <p><strong>Method:</strong> <?= esc($team['payment_method']) ?></p>
            <p><strong>Sender:</strong> <?= esc($team['sender_name']) ?></p>
            <?php if(!empty($team['payment_proof'])): ?>
            <div class="mt-3">
                <p style="color:var(--text-muted);font-size:0.85rem;margin-bottom:0.5rem;">Bukti Pembayaran: <a href="<?= base_url($team['payment_proof']) ?>" target="_blank" style="color:var(--cyan);font-size:0.8rem;"><i class="bi bi-box-arrow-up-right"></i> Buka Full</a></p>
                <a href="<?= base_url($team['payment_proof']) ?>" target="_blank">
                    <img
                        src="<?= base_url($team['payment_proof']) ?>"
                        alt="Bukti Pembayaran <?= esc($team['team_name']) ?>"
                        style="max-width:300px;width:100%;border-radius:10px;border:2px solid var(--glass-border);cursor:pointer;transition:transform 0.2s;"
                        onmouseover="this.style.transform='scale(1.03)'"
                        onmouseout="this.style.transform='scale(1)'"
                        onerror="this.onerror=null;this.parentElement.innerHTML='<p style=color:var(--red)><i class=bi-exclamation-triangle></i> Gambar tidak dapat dimuat</p>';"
                        loading="lazy">
                </a>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>

    <div class="col-lg-6">
        <div class="team-details-card">
            <h5 class="text-gradient mb-3"><i class="bi bi-person-badge me-1"></i> Player Roster</h5>
            <?php if (!empty($team['players'])): ?>
            <div class="table-responsive">
                <table class="table-dark-custom">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Nickname</th>
                            <th>ML ID</th>
                            <th>Role</th>
                            <th>Rank</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($team['players'] as $i => $p): ?>
                        <tr>
                            <td>
                                <?php if ($p['is_substitute']): ?>
                                <span class="badge-status badge-waiting">SUB</span>
                                <?php else: ?>
                                <span style="color:var(--blue-bright);"><?= $i+1 ?></span>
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
            <?php else: ?>
            <p class="text-muted">No players found.</p>
            <?php endif; ?>
        </div>

        <!-- Access Token -->
        <div class="team-details-card">
            <h5 class="text-gradient mb-3"><i class="bi bi-key me-1"></i> Participant Access</h5>
            <p style="font-size:0.85rem;color:var(--text-muted);">Participant Panel Link:</p>
            <div class="glass-card" style="word-break:break-all;font-size:0.85rem;">
                <a href="<?= base_url('/participant/' . $team['access_token']) ?>">
                    <?= base_url('/participant/' . $team['access_token']) ?>
                </a>
            </div>

            <!-- WA Invite Link -->
            <?php $waGroupUrl = 'https://chat.whatsapp.com/Jmv2Lf4YQ500vdVKSWUk3l'; ?>
            <div class="mt-3" style="border-top:1px solid var(--glass-border);padding-top:1rem;">
                <p style="font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">
                    <i class="bi bi-whatsapp me-1" style="color:#25d366;"></i>WA Link Gabung Grup (untuk peserta):
                </p>
                <div class="glass-card" style="word-break:break-all;font-size:0.8rem;padding:0.75rem;display:flex;align-items:center;gap:0.5rem;">
                    <div style="flex:1;">
                        <a href="<?= $waGroupUrl ?>" target="_blank" style="color:#25d366;"><?= $waGroupUrl ?></a>
                    </div>
                    <button onclick="navigator.clipboard.writeText('<?= $waGroupUrl ?>');this.innerHTML='<i class=\'bi bi-check-lg\'></i>';setTimeout(()=>this.innerHTML='<i class=\'bi bi-clipboard\'></i>',2000)"
                            style="background:rgba(37,211,102,0.15);border:1px solid rgba(37,211,102,0.3);color:#25d366;border-radius:8px;padding:0.3rem 0.5rem;cursor:pointer;font-size:0.8rem;"
                            title="Copy link">
                        <i class="bi bi-clipboard"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
