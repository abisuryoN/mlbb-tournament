<?= $this->extend('layouts/base') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero-section" id="hero">
    <!-- Ramadhan decorations -->
    <div class="ramadhan-decor">
        <div class="crescent-moon"></div>
        <div class="star star-1">✦</div>
        <div class="star star-2">✦</div>
        <div class="star star-3">★</div>
        <div class="star star-4">✦</div>
        <div class="star star-5">★</div>
        <div class="lantern lantern-1">🏮</div>
        <div class="lantern lantern-2">🏮</div>
    </div>

    <div class="container position-relative" style="z-index:2;">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-7">
                <!-- Ramadhan badge -->
                <div class="ramadhan-badge animate-fade-down" style="margin-bottom:0.75rem;">
                    <span>🌙</span> RAMADHAN EDITION
                </div>
                <div class="hero-badge animate-fade-down">
                    <i class="bi bi-lightning-charge-fill me-1"></i> MOBILE LEGENDS TOURNAMENT 2026
                </div>
                <h1 class="hero-title animate-fade-up">
                    <span class="text-gradient"><?= esc($tournamentName) ?></span>
                </h1>
                <p class="hero-subtitle animate-fade-up delay-2">
                    100 Tim Terbaik bertarung memperebutkan gelar juara dan hadiah total
                    <strong class="text-gold"><?= esc($prizePool) ?></strong>. Daftarkan timmu sekarang!
                </p>
                <div class="d-flex gap-3 flex-wrap animate-fade-up delay-3">
                    <a href="<?= base_url('/registration') ?>" class="btn-gold px-4 py-3">
                        <i class="bi bi-pencil-square me-2"></i>DAFTAR SEKARANG
                    </a>
                    <a href="#schedule" class="btn-glow px-4 py-3">
                        <i class="bi bi-calendar-event me-2"></i>LIHAT JADWAL
                    </a>
                </div>
                <div class="mt-4 animate-fade-up delay-4">
                    <div class="slots-counter">
                        <span class="slots-number" id="slotsRemaining"><?= $stats['remaining'] ?></span>
                        <span class="slots-text d-block">Slot Tersisa dari 100</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="hero-character-wrapper animate-fade-up delay-3">
                    <div class="hero-character-glow"></div>
                    <svg class="hero-character-img" viewBox="0 0 400 550" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="bodyGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#4a7dff;stop-opacity:0.9"/>
                                <stop offset="50%" style="stop-color:#2a5ddf;stop-opacity:0.8"/>
                                <stop offset="100%" style="stop-color:#1a3daf;stop-opacity:0.7"/>
                            </linearGradient>
                            <linearGradient id="swordGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                                <stop offset="0%" style="stop-color:#ffd700;stop-opacity:1"/>
                                <stop offset="100%" style="stop-color:#ff8c00;stop-opacity:0.8"/>
                            </linearGradient>
                            <linearGradient id="armorGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#00e5ff;stop-opacity:0.6"/>
                                <stop offset="100%" style="stop-color:#4a7dff;stop-opacity:0.4"/>
                            </linearGradient>
                            <filter id="glow">
                                <feGaussianBlur stdDeviation="4" result="coloredBlur"/>
                                <feMerge><feMergeNode in="coloredBlur"/><feMergeNode in="SourceGraphic"/></feMerge>
                            </filter>
                            <filter id="strongGlow">
                                <feGaussianBlur stdDeviation="8" result="coloredBlur"/>
                                <feMerge><feMergeNode in="coloredBlur"/><feMergeNode in="SourceGraphic"/></feMerge>
                            </filter>
                        </defs>
                        <!-- Energy aura -->
                        <ellipse cx="200" cy="500" rx="120" ry="15" fill="rgba(74,125,255,0.15)" filter="url(#strongGlow)"/>
                        <!-- Cape/cloak -->
                        <path d="M 160 200 Q 100 320 130 480 L 200 450 L 270 480 Q 300 320 240 200" fill="url(#bodyGrad)" opacity="0.5"/>
                        <!-- Body -->
                        <path d="M 170 180 L 160 220 L 155 300 L 165 420 L 185 440 L 200 430 L 215 440 L 235 420 L 245 300 L 240 220 L 230 180 Z" fill="url(#bodyGrad)"/>
                        <!-- Armor chest -->
                        <path d="M 175 200 L 170 250 L 200 270 L 230 250 L 225 200 Z" fill="url(#armorGrad)" filter="url(#glow)"/>
                        <!-- Shoulder pads -->
                        <ellipse cx="160" cy="190" rx="25" ry="15" fill="url(#armorGrad)" filter="url(#glow)"/>
                        <ellipse cx="240" cy="190" rx="25" ry="15" fill="url(#armorGrad)" filter="url(#glow)"/>
                        <!-- Head/helmet -->
                        <circle cx="200" cy="155" r="30" fill="url(#bodyGrad)"/>
                        <path d="M 175 145 L 200 125 L 225 145" fill="none" stroke="#ffd700" stroke-width="2" filter="url(#glow)"/>
                        <!-- Eyes glow -->
                        <ellipse cx="190" cy="155" rx="4" ry="2" fill="#00e5ff" filter="url(#strongGlow)">
                            <animate attributeName="opacity" values="0.8;1;0.8" dur="2s" repeatCount="indefinite"/>
                        </ellipse>
                        <ellipse cx="210" cy="155" rx="4" ry="2" fill="#00e5ff" filter="url(#strongGlow)">
                            <animate attributeName="opacity" values="0.8;1;0.8" dur="2s" repeatCount="indefinite"/>
                        </ellipse>
                        <!-- Right arm with SWORD -->
                        <path d="M 240 190 L 280 160 L 300 80" stroke="url(#bodyGrad)" stroke-width="8" fill="none" stroke-linecap="round"/>
                        <!-- Sword blade -->
                        <path d="M 300 80 L 310 20 L 305 15 L 290 75" fill="url(#swordGrad)" filter="url(#strongGlow)">
                            <animate attributeName="opacity" values="0.8;1;0.8" dur="1.5s" repeatCount="indefinite"/>
                        </path>
                        <!-- Sword guard -->
                        <rect x="285" y="75" width="30" height="5" rx="2" fill="#ffd700" filter="url(#glow)"/>
                        <!-- Left arm -->
                        <path d="M 160 190 L 130 230 L 120 280" stroke="url(#bodyGrad)" stroke-width="8" fill="none" stroke-linecap="round"/>
                        <!-- Shield on left arm -->
                        <path d="M 105 250 L 120 240 L 135 250 L 120 290 Z" fill="url(#armorGrad)" filter="url(#glow)"/>
                        <!-- Legs -->
                        <path d="M 185 420 L 175 490 L 178 500" stroke="url(#bodyGrad)" stroke-width="10" fill="none" stroke-linecap="round"/>
                        <path d="M 215 420 L 225 490 L 222 500" stroke="url(#bodyGrad)" stroke-width="10" fill="none" stroke-linecap="round"/>
                        <!-- Energy particles -->
                        <circle cx="150" cy="120" r="2" fill="#ffd700" opacity="0.6" filter="url(#glow)">
                            <animate attributeName="cy" values="120;80;120" dur="3s" repeatCount="indefinite"/>
                            <animate attributeName="opacity" values="0;0.8;0" dur="3s" repeatCount="indefinite"/>
                        </circle>
                        <circle cx="250" cy="100" r="2" fill="#00e5ff" opacity="0.6" filter="url(#glow)">
                            <animate attributeName="cy" values="100;60;100" dur="4s" repeatCount="indefinite"/>
                            <animate attributeName="opacity" values="0;0.8;0" dur="4s" repeatCount="indefinite"/>
                        </circle>
                        <circle cx="320" cy="50" r="3" fill="#ffd700" opacity="0.6" filter="url(#strongGlow)">
                            <animate attributeName="cy" values="50;20;50" dur="2s" repeatCount="indefinite"/>
                            <animate attributeName="opacity" values="0;1;0" dur="2s" repeatCount="indefinite"/>
                        </circle>
                        <circle cx="100" cy="200" r="2" fill="#4a7dff" opacity="0.5" filter="url(#glow)">
                            <animate attributeName="cy" values="200;160;200" dur="3.5s" repeatCount="indefinite"/>
                            <animate attributeName="opacity" values="0;0.7;0" dur="3.5s" repeatCount="indefinite"/>
                        </circle>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Countdown Timer -->
<section class="countdown-section" id="countdown">
    <div class="container text-center">
        <h2 class="section-title text-gradient" data-aos="fade-up">⏰ COUNTDOWN</h2>
        <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">Hitung mundur menuju hari pertandingan</p>

        <div class="countdown-wrapper" data-aos="fade-up" data-aos-delay="200">
            <div class="countdown-item">
                <span class="number" id="cd-days">00</span>
                <span class="label">Hari</span>
            </div>
            <div class="countdown-item">
                <span class="number" id="cd-hours">00</span>
                <span class="label">Jam</span>
            </div>
            <div class="countdown-item">
                <span class="number" id="cd-minutes">00</span>
                <span class="label">Menit</span>
            </div>
            <div class="countdown-item">
                <span class="number" id="cd-seconds">00</span>
                <span class="label">Detik</span>
            </div>
        </div>
    </div>
</section>

<!-- Prize Pool -->
<section class="prize-section" id="prizes">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">🏆 <span class="text-gold">PRIZE POOL</span></h2>
        <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">Total hadiah <?= esc($prizePool) ?></p>

        <div class="row justify-content-center g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="prize-card">
                    <div class="prize-icon">🥈</div>
<div class="prize-rank text-gradient">2nd Place</div>
<div class="prize-amount text-gradient">Rp 2.000.000</div>
                    <p class="text-muted mb-0">Runner Up + Sertifikat</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="prize-card gold" style="transform: scale(1.05);">
                    <div class="prize-icon">🥇</div>
                    <div class="prize-rank text-gold">1st Place</div>
                    <div class="prize-amount text-gold">Rp 3.000.000</div>
                    <p class="text-muted mb-0">Champion + Sertifikatl</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
                <div class="prize-card">
                    <div class="prize-icon">🥉</div>
                    <div class="prize-rank" style="color: #cd7f32;">3rd Place</div>
                    <div class="prize-amount" style="color: #cd7f32;">Rp 1.000.000</div>
                    <p class="text-muted mb-0">3rd Place + Sertifikat</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Schedule -->
<section class="schedule-section" id="schedule">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">📅 <span class="text-gradient">JADWAL TURNAMEN</span></h2>
        <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">Timeline kegiatan turnamen</p>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="schedule-item" data-aos="fade-right" data-aos-delay="200">
                    <div class="schedule-date">
                        <span class="day">25</span>
                        <span class="month">Mar</span>
                    </div>
                    <div>
                        <h5 class="mb-1">Pembukaan Pendaftaran</h5>
                        <p class="text-muted mb-0">Slot terbuka untuk 100 tim</p>
                    </div>
                </div>
                <div class="schedule-item" data-aos="fade-right" data-aos-delay="300">
                    <div class="schedule-date">
                        <span class="day">4</span>
                        <span class="month">Mar</span>
                    </div>
                    <div>
                        <h5 class="mb-1">Penutupan Pendaftaran</h5>
                        <p class="text-muted mb-0">Deadline registrasi & verifikasi</p>
                    </div>
                </div>
                <div class="schedule-item" data-aos="fade-right" data-aos-delay="400">
                    <div class="schedule-date">
                        <span class="day">5</span>
                        <span class="month">Mar</span>
                    </div>
                    <div>
                        <h5 class="mb-1">Technical Meeting</h5>
                        <p class="text-muted mb-0">Briefing rules & format via Discord</p>
                    </div>
                </div>
                <div class="schedule-item" data-aos="fade-right" data-aos-delay="500">
                    <div class="schedule-date">
                        <span class="day">6</span>
                        <span class="month">Mar</span>
                    </div>
                    <div>
                        <h5 class="mb-1">🔥 Tournament Day - Babak Penyisihan</h5>
                        <p class="text-muted mb-0">Round of 100 - Round of 8</p>
                    </div>
                </div>
                <div class="schedule-item" data-aos="fade-right" data-aos-delay="600">
                    <div class="schedule-date">
                        <span class="day">10</span>
                        <span class="month">Mar</span>
                    </div>
                    <div>
                        <h5 class="mb-1">🏆 Grand Final Day</h5>
                        <p class="text-muted mb-0">Quarter Finals - Grand Final</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Rules -->
<section class="rules-section" id="rules">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">📜 <span class="text-gradient">RULES & REGULATIONS</span></h2>
        <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">Peraturan yang wajib dipatuhi semua peserta</p>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="rule-card" data-aos="fade-up" data-aos-delay="200">
                    <span class="rule-number">1</span>
                    <strong>Format:</strong> Single Elimination, BO1 (BO3 untuk Semi Final & Grand Final)
                </div>
                <div class="rule-card" data-aos="fade-up" data-aos-delay="250">
                    <span class="rule-number">2</span>
                    <strong>Roster:</strong> Minimal 5 pemain inti + 2 cadangan (opsional)
                </div>
                <div class="rule-card" data-aos="fade-up" data-aos-delay="300">
                    <span class="rule-number">3</span>
                    <strong>Rank Minimum:</strong> Epic ke atas (Current Season)
                </div>
                <div class="rule-card" data-aos="fade-up" data-aos-delay="350">
                    <span class="rule-number">4</span>
                    <strong>Cheat/Bug Exploit:</strong> Didiskualifikasi permanen
                </div>
                <div class="rule-card" data-aos="fade-up" data-aos-delay="400">
                    <span class="rule-number">5</span>
                    <strong>Toleransi Keterlambatan:</strong> 10 menit, lewat = WO
                </div>
                <div class="rule-card" data-aos="fade-up" data-aos-delay="450">
                    <span class="rule-number">6</span>
                    <strong>Draft Pick Mode:</strong> Wajib menggunakan mode Draft Pick
                </div>
                <div class="rule-card" data-aos="fade-up" data-aos-delay="500">
                    <span class="rule-number">7</span>
                    <strong>Keputusan Panitia:</strong> Keputusan panitia bersifat final dan mengikat
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sponsors -->
<!-- Sponsors -->
<section class="sponsors-section" id="sponsors">
<div class="container text-center">

<h2 class="section-title">🤝 <span class="text-gradient">SPONSORS</span></h2>
<p class="section-subtitle">Didukung oleh</p>

<div class="row justify-content-center g-4">

<div class="col-6 col-md-3">
<div class="sponsor-card sponsor-box">
<img src="<?= base_url('Images/logo1.png') ?>" class="sponsor-logo">
</div>
</div>

<div class="col-6 col-md-3">
<div class="sponsor-card sponsor-box">
<img src="<?= base_url('Images/logo2.png') ?>" class="sponsor-logo">
</div>
</div>

<div class="col-6 col-md-3">
<div class="sponsor-card sponsor-box">
<img src="<?= base_url('Images/logo3.png') ?>" class="sponsor-logo">
</div>
</div>

<div class="col-6 col-md-3">
<div class="sponsor-card sponsor-box">
<img src="<?= base_url('Images/logo4.png') ?>" class="sponsor-logo">
</div>
</div>

</div>

</div>
</section>

<!-- FAQ -->
<section class="faq-section" id="faq">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">❓ <span class="text-gradient">FAQ</span></h2>
        <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">Pertanyaan yang sering ditanyakan</p>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="faqAccordion">
                    <div class="faq-item" data-aos="fade-up" data-aos-delay="200">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq1">
                                Bagaimana cara mendaftar?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Klik tombol "Daftar Sekarang", isi form pendaftaran lengkap dengan data tim dan bukti pembayaran. Setelah verifikasi, tim kamu akan mendapat Team ID.
                            </div>
                        </div>
                    </div>
                    <div class="faq-item" data-aos="fade-up" data-aos-delay="250">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Berapa biaya pendaftaran?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Biaya pendaftaran Rp 85.000 per tim. Pembayaran bisa melalui transfer bank atau e-wallet.
                            </div>
                        </div>
                    </div>
                    <div class="faq-item" data-aos="fade-up" data-aos-delay="300">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Apakah bisa mengganti pemain setelah mendaftar?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Penggantian pemain bisa dilakukan sebelum Technical Meeting dengan menghubungi panitia. Setelah TM, roster bersifat final.
                            </div>
                        </div>
                    </div>
                    <div class="faq-item" data-aos="fade-up" data-aos-delay="350">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq4">
                                Bagaimana format pertandingannya?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Format Single Elimination. Babak penyisihan BO1, Semi Final dan Grand Final BO3. Draft Pick wajib digunakan.
                            </div>
                        </div>
                    </div>
                    <div class="faq-item" data-aos="fade-up" data-aos-delay="400">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq5">
                                Bagaimana jika terjadi masalah koneksi/lag?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Pause diperbolehkan 1x per match (max 5 menit). Masalah koneksi berulang menjadi tanggung jawab tim masing-masing.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container text-center position-relative" style="z-index:1;">
        <h2 class="section-title mb-3" data-aos="fade-up">
            <span class="text-gold">SIAP BERTARUNG?</span>
        </h2>
        <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100" style="margin-bottom:2rem;">
            Jangan sampai kehabisan slot! <?= $stats['remaining'] ?> slot tersisa.
        </p>
        <a href="<?= base_url('/registration') ?>" class="btn-gold px-5 py-3 fs-5" data-aos="zoom-in" data-aos-delay="200">
            <i class="bi bi-pencil-square me-2"></i>DAFTAR SEKARANG
        </a>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Countdown Timer
(function() {

    // 6 Maret 2026 Jam 19:30 WIB
    const targetDate = new Date(2026, 2, 6, 19, 30, 0).getTime();
    // format: (tahun, bulan-1, tanggal, jam, menit, detik)

    function updateCountdown() {
        const now = new Date().getTime();
        const diff = targetDate - now;

        if (diff <= 0) {
            document.getElementById('cd-days').textContent = '00';
            document.getElementById('cd-hours').textContent = '00';
            document.getElementById('cd-minutes').textContent = '00';
            document.getElementById('cd-seconds').textContent = '00';
            return;
        }

        const days = Math.floor(diff / (1000 * 60 * 60 * 24));
        const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((diff % (1000 * 60)) / 1000);

        document.getElementById('cd-days').textContent = String(days).padStart(2, '0');
        document.getElementById('cd-hours').textContent = String(hours).padStart(2, '0');
        document.getElementById('cd-minutes').textContent = String(minutes).padStart(2, '0');
        document.getElementById('cd-seconds').textContent = String(seconds).padStart(2, '0');
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);

})();
// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});

// Navbar background on scroll
window.addEventListener('scroll', function() {
    const nav = document.querySelector('.navbar-esports');
    if (window.scrollY > 100) {
        nav.style.background = 'rgba(10, 14, 26, 0.98)';
        nav.style.boxShadow = '0 4px 20px rgba(0,0,0,0.3)';
    } else {
        nav.style.background = 'rgba(10, 14, 26, 0.95)';
        nav.style.boxShadow = 'none';
    }
});
</script>
<?= $this->endSection() ?>
