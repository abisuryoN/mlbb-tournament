<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="admin-topbar">
    <div>
        <h2 style="font-family:var(--font-heading);font-size:1.5rem;">
            <i class="bi bi-megaphone-fill me-2 text-gradient"></i>Announcements
        </h2>
    </div>
    <button class="btn-glow" data-bs-toggle="modal" data-bs-target="#newAnnouncement" style="font-size:0.85rem;">
        <i class="bi bi-plus-lg me-1"></i> New Announcement
    </button>
</div>

<!-- Announcements List -->
<?php if (empty($announcements)): ?>
<div class="glass-card text-center py-5">
    <i class="bi bi-megaphone d-block" style="font-size:3rem;color:var(--text-muted);"></i>
    <p class="text-muted mt-2">Belum ada pengumuman.</p>
</div>
<?php else: ?>
<?php foreach ($announcements as $ann): ?>
<div class="announcement-card type-<?= esc($ann['type']) ?>">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <span class="announcement-type-badge type-badge-<?= esc($ann['type']) ?>"><?= esc($ann['type']) ?></span>
            <h5 class="ann-title mt-2"><?= esc($ann['title']) ?></h5>
        </div>
        <form method="post" action="<?= base_url('admin/announcements/delete/'.$ann['id']) ?>" onsubmit="return confirmAction(this, 'Hapus pengumuman ini? Tindakan ini tidak bisa dibatalkan.', 'Hapus Pengumuman')">
            <button class="btn btn-sm btn-outline-light" style="opacity:0.5;" type="submit"><i class="bi bi-trash"></i></button>
        </form>
    </div>
    <div class="ann-content"><?= nl2br(esc($ann['content'])) ?></div>
    <div class="ann-meta">
        <span><i class="bi bi-clock me-1"></i><?= date('d M Y H:i', strtotime($ann['created_at'])) ?></span>
    </div>
</div>
<?php endforeach; ?>
<?php endif; ?>

<!-- New Announcement Modal -->
<div class="modal fade" id="newAnnouncement" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" style="font-family:var(--font-heading);">
                    <i class="bi bi-megaphone-fill me-2 text-gradient"></i>New Announcement
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post" action="<?= base_url('admin/announcements/store') ?>">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label-glow">Title *</label>
                        <input type="text" name="title" class="form-control form-control-dark" required placeholder="Judul pengumuman">
                    </div>
                    <div class="mb-3">
                        <label class="form-label-glow">Content *</label>
                        <textarea name="content" class="form-control form-control-dark" rows="4" required placeholder="Isi pengumuman"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-glow">Type</label>
                        <select name="type" class="form-select form-select-dark">
                            <option value="info">Info</option>
                            <option value="warning">Warning</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-glow">Publish</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
