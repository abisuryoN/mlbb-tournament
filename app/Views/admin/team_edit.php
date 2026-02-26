<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="admin-topbar">
    <div>
        <h2 style="font-family:var(--font-heading);font-size:1.5rem;">
            <i class="bi bi-pencil-square me-2 text-gradient"></i>Edit Tim - <?= esc($team['team_name']) ?>
        </h2>
    </div>
    <a href="<?= base_url('admin/teams/view/'.$team['id']) ?>" class="btn btn-outline-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="glass-card">
            <form method="post" action="<?= base_url('admin/teams/update/'.$team['id']) ?>">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label-glow">Team Name</label>
                        <input type="text" name="team_name" class="form-control form-control-dark" value="<?= esc($team['team_name']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-glow">Captain Name</label>
                        <input type="text" name="captain_name" class="form-control form-control-dark" value="<?= esc($team['captain_name']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-glow">WhatsApp</label>
                        <input type="text" name="whatsapp" class="form-control form-control-dark" value="<?= esc($team['whatsapp']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-glow">Email</label>
                        <input type="email" name="email" class="form-control form-control-dark" value="<?= esc($team['email']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-glow">City</label>
                        <input type="text" name="city" class="form-control form-control-dark" value="<?= esc($team['city']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-glow">Status</label>
                        <select name="status" class="form-select form-select-dark">
                            <?php foreach (['pending','waiting_payment','verified','rejected','checked_in'] as $s): ?>
                            <option value="<?= $s ?>" <?= $team['status'] === $s ? 'selected' : '' ?>><?= ucfirst(str_replace('_',' ',$s)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="text-end mt-4">
                    <button type="submit" class="btn-glow"><i class="bi bi-check-lg me-1"></i> Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
