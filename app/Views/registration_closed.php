<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>
<div class="registration-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <div class="glass-card registration-closed animate-bounce-in">
                    <div class="closed-icon"><i class="bi bi-x-circle-fill"></i></div>
                    <h2 class="text-gradient mb-3">Pendaftaran Ditutup</h2>
                    <p class="text-muted">Slot pendaftaran 128 tim sudah penuh atau pendaftaran telah ditutup oleh panitia.</p>
                    <a href="<?= base_url('/') ?>" class="btn-glow mt-3"><i class="bi bi-house-door me-1"></i> Kembali ke Home</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
