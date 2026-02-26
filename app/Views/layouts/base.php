<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="MLBB Tournament Management System - Turnamen Mobile Legends Bang Bang Profesional">
    <title><?= $title ?? 'MLBB Tournament' ?> | MLBB Tournament System</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- AOS Animate -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <!-- Base CSS -->
    <link rel="stylesheet" href="<?= base_url('css/base.css') ?>">
    <!-- Page CSS -->
    <?php if (isset($css)): ?>
    <link rel="stylesheet" href="<?= base_url('css/' . $css) ?>">
    <?php endif; ?>
</head>
<body>
    <!-- Particles Background -->
    <div class="particles-container" id="particles"></div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-esports">
        <div class="container">
            <a class="navbar-brand navbar-brand-glow" href="<?= base_url('/') ?>">
                <i class="bi bi-controller me-2"></i>MLBB TOURNAMENT
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
                <i class="bi bi-list text-white fs-4"></i>
            </button>
            <div class="collapse navbar-collapse" id="navMain">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link text-light" href="<?= base_url('/') ?>"><i class="bi bi-house-door me-1"></i> Home</a></li>
                    <li class="nav-item"><a class="nav-link text-light" href="<?= base_url('/') ?>#schedule"><i class="bi bi-calendar-event me-1"></i> Schedule</a></li>
                    <li class="nav-item"><a class="nav-link text-light" href="<?= base_url('/') ?>#rules"><i class="bi bi-book me-1"></i> Rules</a></li>
                    <li class="nav-item"><a class="nav-link text-light" href="<?= base_url('/') ?>#faq"><i class="bi bi-question-circle me-1"></i> FAQ</a></li>
                    <li class="nav-item">
                        <a class="nav-link btn-glow ms-2 px-3 py-2" href="<?= base_url('/registration') ?>">
                            <i class="bi bi-pencil-square me-1"></i> Register Now
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main style="padding-top: 70px; position: relative; z-index: 1;">
        <!-- Flash Messages -->
        <?php if (session()->getFlashdata('success')): ?>
        <div class="container mt-3">
            <div class="alert-esports alert-success animate-fade-down">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <span><?= session()->getFlashdata('success') ?></span>
            </div>
        </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
        <div class="container mt-3">
            <div class="alert-esports alert-danger animate-fade-down">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                <span><?= session()->getFlashdata('error') ?></span>
            </div>
        </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer class="py-4 mt-5 border-top" style="border-color: var(--glass-border) !important; background: var(--navy-darker);">
        <div class="container text-center">
            <p class="text-muted mb-1" style="color: var(--text-muted) !important;">
                <i class="bi bi-controller me-1"></i> MLBB Tournament Management System &copy; <?= date('Y') ?>
            </p>
            <p class="mb-0" style="font-size: 0.8rem; color: var(--text-muted);">
                Built with <i class="bi bi-heart-fill text-danger"></i> for Esports Community
            </p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, easing: 'ease-out-cubic', once: true, offset: 50 });

        // Generate floating particles
        (function() {
            const container = document.getElementById('particles');
            if (!container) return;
            for (let i = 0; i < 30; i++) {
                const p = document.createElement('div');
                p.className = 'particle';
                p.style.left = Math.random() * 100 + '%';
                p.style.top = Math.random() * 100 + '%';
                p.style.width = (Math.random() * 4 + 2) + 'px';
                p.style.height = p.style.width;
                p.style.animationDuration = (Math.random() * 6 + 4) + 's';
                p.style.animationDelay = (Math.random() * 4) + 's';
                p.style.opacity = Math.random() * 0.4 + 0.1;
                container.appendChild(p);
            }
        })();

        // Auto-dismiss alerts
        setTimeout(() => {
            document.querySelectorAll('.alert-esports').forEach(el => {
                el.style.transition = 'opacity 0.5s, transform 0.5s';
                el.style.opacity = '0';
                el.style.transform = 'translateY(-20px)';
                setTimeout(() => el.remove(), 500);
            });
        }, 5000);
    </script>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/6285719630624?text=Assalamualaikum%20Kak%20Abi%2C%0A%0ASaya%20ingin%20bertanya%20mengenai%20Tournament%20MLBB%20Ramadhan%20Cup%202026.%20%F0%9F%99%8F"
       target="_blank"
       id="waFloating"
       class="wa-floating-btn"
       title="Chat Admin via WhatsApp">
        <div class="wa-pulse-ring"></div>
        <div class="wa-icon-wrapper">
            <svg viewBox="0 0 32 32" width="28" height="28" fill="#fff">
                <path d="M16.004 0C7.175 0 0 7.175 0 16.004c0 2.823.737 5.58 2.137 8.012L.073 32l8.185-2.044A15.92 15.92 0 0016.004 32C24.833 32 32 24.825 32 16.004 32 7.175 24.833 0 16.004 0zm0 29.32a13.26 13.26 0 01-7.16-2.086l-.514-.306-5.322 1.33 1.347-5.202-.335-.533A13.25 13.25 0 012.68 16.004c0-7.345 5.98-13.324 13.324-13.324 7.345 0 13.316 5.98 13.316 13.324 0 7.345-5.971 13.316-13.316 13.316zm7.304-9.978c-.4-.2-2.367-1.168-2.734-1.301-.367-.133-.634-.2-.9.2s-1.034 1.3-1.268 1.568c-.233.267-.467.3-.867.1s-1.688-.622-3.215-1.984c-1.189-1.06-1.99-2.37-2.224-2.77-.233-.4-.025-.617.175-.816.18-.18.4-.467.6-.7.2-.234.267-.4.4-.668.133-.267.067-.5-.033-.7-.1-.2-.9-2.168-1.234-2.968-.325-.78-.655-.674-.9-.686-.233-.012-.5-.014-.767-.014s-.7.1-1.067.5c-.367.4-1.4 1.368-1.4 3.336 0 1.967 1.434 3.867 1.634 4.134.2.267 2.822 4.31 6.84 6.043.955.413 1.7.66 2.282.844.959.305 1.832.262 2.522.159.77-.115 2.367-.968 2.7-1.902.333-.934.333-1.734.233-1.902-.1-.167-.367-.267-.767-.467z"/>
            </svg>
        </div>
        <span class="wa-tooltip">Chat Admin 💬</span>
    </a>

    <style>
    .wa-floating-btn {
        position: fixed;
        bottom: 28px;
        right: 28px;
        z-index: 9999;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .wa-floating-btn:hover {
        transform: scale(1.1) translateY(-4px);
    }
    .wa-icon-wrapper {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #25d366, #128c7e);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 20px rgba(37, 211, 102, 0.4), 0 0 0 0 rgba(37, 211, 102, 0.3);
        position: relative;
        z-index: 2;
        transition: box-shadow 0.3s ease;
    }
    .wa-floating-btn:hover .wa-icon-wrapper {
        box-shadow: 0 6px 30px rgba(37, 211, 102, 0.6), 0 0 0 0 rgba(37, 211, 102, 0.4);
    }
    .wa-pulse-ring {
        position: absolute;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        border: 2px solid rgba(37, 211, 102, 0.5);
        right: 0;
        bottom: 0;
        animation: wa-pulse 2s ease-out infinite;
        z-index: 1;
    }
    @keyframes wa-pulse {
        0% { transform: scale(1); opacity: 0.6; }
        100% { transform: scale(1.8); opacity: 0; }
    }
    .wa-tooltip {
        position: absolute;
        right: 70px;
        background: linear-gradient(135deg, #25d366, #128c7e);
        color: #fff;
        padding: 0.5rem 1rem;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 700;
        white-space: nowrap;
        opacity: 0;
        transform: translateX(10px);
        transition: all 0.3s ease;
        pointer-events: none;
        box-shadow: 0 4px 15px rgba(37, 211, 102, 0.3);
    }
    .wa-tooltip::after {
        content: '';
        position: absolute;
        right: -6px;
        top: 50%;
        transform: translateY(-50%);
        width: 0;
        height: 0;
        border-left: 6px solid #128c7e;
        border-top: 6px solid transparent;
        border-bottom: 6px solid transparent;
    }
    .wa-floating-btn:hover .wa-tooltip {
        opacity: 1;
        transform: translateX(0);
    }
    @media (max-width: 768px) {
        .wa-floating-btn { bottom: 20px; right: 20px; }
        .wa-icon-wrapper { width: 52px; height: 52px; }
        .wa-icon-wrapper svg { width: 24px; height: 24px; }
        .wa-pulse-ring { width: 52px; height: 52px; }
        .wa-tooltip { display: none; }
    }
    </style>

    <?= $this->renderSection('scripts') ?>
</body>
</html>
