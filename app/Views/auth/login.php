<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | MLBB Tournament</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/base.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/login.css') ?>">
</head>
<body class="login-page">
    <div class="particles-container" id="particles"></div>

    <div class="login-card" style="z-index:1; position:relative;">
        <div class="login-logo">
            <i class="bi bi-shield-lock-fill"></i>
            <h3 class="text-gradient">ADMIN LOGIN</h3>
            <p>MLBB Tournament Control Panel</p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
        <div class="alert-esports alert-danger mb-3 animate-fade-down">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span style="font-size:0.9rem;"><?= session()->getFlashdata('error') ?></span>
        </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
        <div class="alert-esports alert-success mb-3 animate-fade-down">
            <i class="bi bi-check-circle-fill"></i>
            <span style="font-size:0.9rem;"><?= session()->getFlashdata('success') ?></span>
        </div>
        <?php endif; ?>

        <form action="<?= base_url('/auth/authenticate') ?>" method="post">
            <div class="mb-3">
                <label class="form-label-glow">Username</label>
                <div class="input-group">
                    <span class="input-group-text" style="background:var(--navy-darker);border-color:var(--navy-light);color:var(--text-muted);">
                        <i class="bi bi-person-fill"></i>
                    </span>
                    <input type="text" name="username" class="form-control form-control-dark" placeholder="Enter username" required autofocus>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label-glow">Password</label>
                <div class="input-group">
                    <span class="input-group-text" style="background:var(--navy-darker);border-color:var(--navy-light);color:var(--text-muted);">
                        <i class="bi bi-lock-fill"></i>
                    </span>
                    <input type="password" name="password" class="form-control form-control-dark" placeholder="Enter password" required id="passInput">
                    <button type="button" class="input-group-text" style="background:var(--navy-darker);border-color:var(--navy-light);color:var(--text-muted);cursor:pointer;" onclick="togglePass()">
                        <i class="bi bi-eye-fill" id="passToggleIcon"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn-glow w-100 py-3">
                <i class="bi bi-box-arrow-in-right me-2"></i>LOGIN
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="<?= base_url('/') ?>" style="color:var(--text-muted);font-size:0.85rem;">
                <i class="bi bi-arrow-left me-1"></i> Back to Home
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePass() {
            const inp = document.getElementById('passInput');
            const icon = document.getElementById('passToggleIcon');
            if (inp.type === 'password') {
                inp.type = 'text';
                icon.className = 'bi bi-eye-slash-fill';
            } else {
                inp.type = 'password';
                icon.className = 'bi bi-eye-fill';
            }
        }

        // Particles
        const container = document.getElementById('particles');
        for (let i = 0; i < 20; i++) {
            const p = document.createElement('div');
            p.className = 'particle';
            p.style.left = Math.random() * 100 + '%';
            p.style.top = Math.random() * 100 + '%';
            p.style.animationDuration = (Math.random() * 6 + 4) + 's';
            p.style.animationDelay = (Math.random() * 4) + 's';
            container.appendChild(p);
        }
    </script>
</body>
</html>
