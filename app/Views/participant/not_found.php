<?= $this->extend('layouts/base') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 text-center">
            <div class="glass-card animate-bounce-in">
                <i class="bi bi-question-circle d-block" style="font-size:5rem;color:var(--orange);margin-bottom:1rem;"></i>
                <h2 class="text-gradient mb-3">Token Tidak Valid</h2>
                <p class="text-muted">Link yang kamu gunakan tidak valid atau tim tidak ditemukan. Pastikan link yang diberikan saat pendaftaran sudah benar.</p>
                <a href="<?= base_url('/') ?>" class="btn-glow mt-3"><i class="bi bi-house-door me-1"></i> Kembali ke Home</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
