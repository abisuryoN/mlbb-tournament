<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin Panel' ?> | MLBB Admin</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Base CSS -->
    <link rel="stylesheet" href="<?= base_url('css/base.css') ?>">
    <!-- Page CSS -->
    <?php if (isset($css)): ?>
    <link rel="stylesheet" href="<?= base_url('css/' . $css) ?>">
    <?php endif; ?>
</head>
<body>
    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <h5><i class="bi bi-controller me-2"></i>MLBB ADMIN</h5>
            <small>Tournament Control Panel</small>
        </div>
        <ul class="nav flex-column sidebar-nav">
            <li class="nav-item">
                <a class="nav-link <?= ($active ?? '') === 'dashboard' ? 'active' : '' ?>" href="<?= base_url('admin/dashboard') ?>">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($active ?? '') === 'teams' ? 'active' : '' ?>" href="<?= base_url('admin/teams') ?>">
                    <i class="bi bi-people-fill"></i> Teams
                    <?php if (($notifWaitingPayment ?? 0) > 0): ?>
                    <span style="background:#ffa500;color:#000;font-size:0.65rem;font-weight:700;padding:2px 7px;border-radius:10px;margin-left:6px;animation:pulse-badge 2s infinite;"><?= $notifWaitingPayment ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($active ?? '') === 'tournament' ? 'active' : '' ?>" href="<?= base_url('admin/tournament') ?>">
                    <i class="bi bi-trophy-fill"></i> Tournament
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($active ?? '') === 'checkin' ? 'active' : '' ?>" href="<?= base_url('admin/checkin') ?>">
                    <i class="bi bi-check2-circle"></i> Check-In
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($active ?? '') === 'announcements' ? 'active' : '' ?>" href="<?= base_url('admin/announcements') ?>">
                    <i class="bi bi-megaphone-fill"></i> Announcements
                </a>
            </li>
            <li class="nav-item mt-3" style="border-top:1px solid var(--glass-border); padding-top:0.5rem;">
                <a class="nav-link" href="<?= base_url('/') ?>" target="_blank">
                    <i class="bi bi-box-arrow-up-right"></i> View Site
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-danger" href="<?= base_url('auth/logout') ?>">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </a>
            </li>
        </ul>
    </aside>

    <!-- Main Content -->
    <div class="admin-content" id="adminContent">
        <!-- Mobile toggle -->
        <button class="btn btn-sm d-lg-none mb-3" style="background:var(--navy-light);color:var(--text-primary);" onclick="document.getElementById('adminSidebar').classList.toggle('show')">
            <i class="bi bi-list fs-4"></i>
        </button>

        <!-- Flash Messages -->
        <?php if (session()->getFlashdata('success')): ?>
        <div class="alert-esports alert-success animate-fade-down mb-3">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <span><?= session()->getFlashdata('success') ?></span>
        </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
        <div class="alert-esports alert-danger animate-fade-down mb-3">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <span><?= session()->getFlashdata('error') ?></span>
        </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-dismiss alerts
        setTimeout(() => {
            document.querySelectorAll('.alert-esports').forEach(el => {
                el.style.transition = 'opacity 0.5s, transform 0.5s';
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 500);
            });
        }, 5000);
    </script>

    <?= $this->renderSection('scripts') ?>

    <!-- Custom Confirmation Modal -->
    <div class="modal fade" id="confirmModal" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content" style="background:var(--navy-dark);border:1px solid rgba(255,71,87,0.3);border-radius:16px;overflow:hidden;">
                <!-- Red accent top bar -->
                <div style="height:3px;background:linear-gradient(90deg,var(--red),#ff6b81,var(--red));"></div>
                <div class="modal-body text-center py-4 px-4">
                    <!-- Warning icon -->
                    <div style="width:64px;height:64px;border-radius:50%;background:rgba(255,71,87,0.12);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;border:2px solid rgba(255,71,87,0.25);animation:confirm-icon-pulse 2s ease-in-out infinite;">
                        <i class="bi bi-exclamation-triangle-fill" style="font-size:1.8rem;color:var(--red);"></i>
                    </div>
                    <h6 style="font-family:var(--font-heading);font-size:1rem;color:var(--text-primary);margin-bottom:0.5rem;" id="confirmTitle">Konfirmasi</h6>
                    <p style="color:var(--text-muted);font-size:0.85rem;margin-bottom:1.5rem;line-height:1.5;" id="confirmMessage">Apakah Anda yakin?</p>
                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="px-4 py-2" data-bs-dismiss="modal"
                                style="background:var(--navy-mid);color:var(--text-secondary);border:1px solid var(--glass-border);border-radius:10px;font-weight:600;font-size:0.85rem;cursor:pointer;transition:all 0.2s;">
                            <i class="bi bi-x-lg me-1"></i>Batal
                        </button>
                        <button type="button" id="confirmBtn" class="px-4 py-2"
                                style="background:linear-gradient(135deg,var(--red-dark),var(--red));color:#fff;border:none;border-radius:10px;font-weight:700;font-size:0.85rem;cursor:pointer;transition:all 0.2s;box-shadow:0 4px 15px rgba(255,71,87,0.3);"
                                onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 20px rgba(255,71,87,0.5)'"
                                onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 15px rgba(255,71,87,0.3)'">
                            <i class="bi bi-trash-fill me-1"></i>Ya, Hapus!
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
    @keyframes pulse-badge {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.7; transform: scale(1.15); }
    }
    @keyframes confirm-icon-pulse {
        0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255,71,87,0.2); }
        50% { transform: scale(1.05); box-shadow: 0 0 0 8px rgba(255,71,87,0); }
    }
    </style>

    <script>
    // Reusable confirm modal
    let _confirmForm = null;
    const _confirmModal = new bootstrap.Modal(document.getElementById('confirmModal'));

    function confirmAction(formOrCallback, message, title) {
        document.getElementById('confirmMessage').textContent = message || 'Apakah Anda yakin ingin melakukan ini?';
        document.getElementById('confirmTitle').textContent = title || 'Konfirmasi Hapus';
        _confirmForm = formOrCallback;
        _confirmModal.show();
        return false;
    }

    document.getElementById('confirmBtn').addEventListener('click', function() {
        if (_confirmForm) {
            if (typeof _confirmForm === 'function') {
                _confirmForm();
            } else if (_confirmForm.submit) {
                _confirmForm.submit();
            }
        }
        _confirmModal.hide();
        _confirmForm = null;
    });
    </script>
</body>
</html>
