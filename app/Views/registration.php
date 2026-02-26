<?= $this->extend('layouts/base') ?>

<?= $this->section('content') ?>
<div class="registration-page">
    <div class="container">

        <?php if (session()->getFlashdata('team_code')): ?>
        <!-- Success State -->
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="glass-card registration-success animate-bounce-in">
                    <div class="success-icon"><i class="bi bi-check-circle-fill"></i></div>
                    <h2 class="text-gradient mb-3">Pendaftaran Berhasil!</h2>
                    <div class="team-code"><?= session()->getFlashdata('team_code') ?></div>
                    <p class="text-muted mt-3">Simpan Team ID dan link di bawah ini untuk mengakses Participant Panel:</p>
                    <div class="glass-card" style="text-align:left; word-break:break-all;">
                        <strong class="text-gradient">Link Panel:</strong><br>
                        <a href="<?= base_url('/participant/' . session()->getFlashdata('access_token')) ?>">
                            <?= base_url('/participant/' . session()->getFlashdata('access_token')) ?>
                        </a>
                    </div>
                    <div class="mt-4">
                        <a href="<?= base_url('/') ?>" class="btn-glow">
                            <i class="bi bi-house-door me-1"></i> Kembali ke Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php else: ?>
        <!-- Registration Form -->
        <div class="text-center mb-4">
            <h2 class="section-title text-gradient animate-fade-up">📝 TEAM REGISTRATION</h2>
            <p class="section-subtitle animate-fade-up delay-1" style="margin-bottom:1rem;">
                Daftarkan timmu sekarang! <strong class="text-gold"><?= $remaining ?> slot tersisa</strong>
            </p>
        </div>

        <!-- Wizard Steps -->
        <div class="wizard-steps animate-fade-up delay-2" id="wizardSteps">
            <div class="wizard-step active" data-step="1">
                <span class="step-number">1</span> <span class="d-none d-md-inline">Team Info</span>
            </div>
            <div class="wizard-connector"></div>
            <div class="wizard-step" data-step="2">
                <span class="step-number">2</span> <span class="d-none d-md-inline">Player Roster</span>
            </div>
            <div class="wizard-connector"></div>
            <div class="wizard-step" data-step="3">
                <span class="step-number">3</span> <span class="d-none d-md-inline">Payment</span>
            </div>
            <div class="wizard-connector"></div>
            <div class="wizard-step" data-step="4">
                <span class="step-number">4</span> <span class="d-none d-md-inline">Confirm</span>
            </div>
        </div>

        <form action="<?= base_url('/registration/store') ?>" method="post" enctype="multipart/form-data" id="regForm" novalidate>

        <!-- Step 1: Team Info -->
        <div class="form-step active" data-step="1">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="glass-card">
                        <h4 class="text-gradient mb-4"><i class="bi bi-people-fill me-2"></i>Team Information</h4>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label-glow">Team Name *</label>
                                <input type="text" name="team_name" class="form-control form-control-dark" required placeholder="Enter team name">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-glow">Captain Name *</label>
                                <input type="text" name="captain_name" class="form-control form-control-dark" required placeholder="Captain's full name">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-glow">WhatsApp Number *</label>
                                <input type="text" name="whatsapp" class="form-control form-control-dark" required placeholder="08xxxxxxxxxx">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-glow">Email *</label>
                                <input type="email" name="email" class="form-control form-control-dark" required placeholder="team@email.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-glow">City / Community</label>
                                <input type="text" name="city" class="form-control form-control-dark" placeholder="Your city">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-glow">Team Logo</label>
                                <input type="file" name="team_logo" class="form-control form-control-dark" accept="image/*" id="logoInput">
                                <img class="logo-preview mt-2" id="logoPreview">
                            </div>
                        </div>
                        <div class="text-end mt-4">
                            <button type="button" class="btn-glow" onclick="nextStep(2)">
                                Next <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 2: Player Roster -->
        <div class="form-step" data-step="2">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="glass-card">
                        <h4 class="text-gradient mb-4"><i class="bi bi-person-badge me-2"></i>Player Roster</h4>
                        <input type="hidden" name="player_count" id="playerCount" value="5">

                        <div id="playerRows">
                            <?php
                            $roles = ['Gold Lane', 'EXP Lane', 'Jungler', 'Mid Lane', 'Roamer'];
                            $ranks = ['Warrior', 'Elite', 'Master', 'Grandmaster', 'Epic', 'Legend', 'Mythic', 'Mythical Honor', 'Mythical Glory', 'Mythical Immortal'];
                            for ($i = 1; $i <= 5; $i++):
                            ?>
                            <div class="player-row">
                                <span class="player-badge">Player <?= $i ?></span>
                                <div class="row g-3 mt-2">
                                    <div class="col-md-4">
                                        <label class="form-label-glow">Full Name *</label>
                                        <input type="text" name="player_name_<?= $i ?>" class="form-control form-control-dark" required placeholder="Player name">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label-glow">In-game Nickname *</label>
                                        <input type="text" name="player_nickname_<?= $i ?>" class="form-control form-control-dark" required placeholder="IGN">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label-glow">ML ID *</label>
                                        <input type="text" name="player_ml_id_<?= $i ?>" class="form-control form-control-dark" required placeholder="ID">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label-glow">Server ID *</label>
                                        <input type="text" name="player_server_id_<?= $i ?>" class="form-control form-control-dark" required placeholder="Server">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label-glow">Role *</label>
                                        <select name="player_role_<?= $i ?>" class="form-select form-select-dark" required>
                                            <option value="">Select...</option>
                                            <?php foreach ($roles as $r): ?>
                                            <option value="<?= $r ?>"><?= $r ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label-glow">Current Rank *</label>
                                        <select name="player_current_rank_<?= $i ?>" class="form-select form-select-dark" required>
                                            <option value="">Select...</option>
                                            <?php foreach ($ranks as $r): ?>
                                            <option value="<?= $r ?>"><?= $r ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label-glow">Highest Rank *</label>
                                        <select name="player_highest_rank_<?= $i ?>" class="form-select form-select-dark" required>
                                            <option value="">Select...</option>
                                            <?php foreach ($ranks as $r): ?>
                                            <option value="<?= $r ?>"><?= $r ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <?php endfor; ?>
                        </div>

                        <!-- Substitute -->
                        <div id="substituteSection" style="display:none;">

                            <!-- Substitute 1 -->
                            <div class="player-row substitute">
                                <span class="player-badge">Substitute 1</span>
                                <div class="row g-3 mt-2">
                                    <div class="col-md-4">
                                        <label class="form-label-glow">Full Name</label>
                                        <input type="text" name="player_name_6" class="form-control form-control-dark" placeholder="Sub name">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label-glow">Nickname</label>
                                        <input type="text" name="player_nickname_6" class="form-control form-control-dark" placeholder="IGN">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label-glow">ML ID</label>
                                        <input type="text" name="player_ml_id_6" class="form-control form-control-dark" placeholder="ID">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label-glow">Server ID</label>
                                        <input type="text" name="player_server_id_6" class="form-control form-control-dark" placeholder="Server">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label-glow">Role</label>
                                        <select name="player_role_6" class="form-select form-select-dark">
                                            <option value="">Select...</option>
                                            <?php foreach ($roles as $r): ?>
                                            <option value="<?= $r ?>"><?= $r ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label-glow">Current Rank</label>
                                        <select name="player_current_rank_6" class="form-select form-select-dark">
                                            <option value="">Select...</option>
                                            <?php foreach ($ranks as $r): ?>
                                            <option value="<?= $r ?>"><?= $r ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label-glow">Highest Rank</label>
                                        <select name="player_highest_rank_6" class="form-select form-select-dark">
                                            <option value="">Select...</option>
                                            <?php foreach ($ranks as $r): ?>
                                            <option value="<?= $r ?>"><?= $r ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Substitute 2 -->
                            <div class="player-row substitute">
                                <span class="player-badge">Substitute 2</span>
                                <div class="row g-3 mt-2">
                                    <div class="col-md-4">
                                        <label class="form-label-glow">Full Name</label>
                                        <input type="text" name="player_name_7" class="form-control form-control-dark" placeholder="Sub name">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label-glow">Nickname</label>
                                        <input type="text" name="player_nickname_7" class="form-control form-control-dark" placeholder="IGN">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label-glow">ML ID</label>
                                        <input type="text" name="player_ml_id_7" class="form-control form-control-dark" placeholder="ID">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label-glow">Server ID</label>
                                        <input type="text" name="player_server_id_7" class="form-control form-control-dark" placeholder="Server">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label-glow">Role</label>
                                        <select name="player_role_7" class="form-select form-select-dark">
                                            <option value="">Select...</option>
                                            <?php foreach ($roles as $r): ?>
                                            <option value="<?= $r ?>"><?= $r ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label-glow">Current Rank</label>
                                        <select name="player_current_rank_7" class="form-select form-select-dark">
                                            <option value="">Select...</option>
                                            <?php foreach ($ranks as $r): ?>
                                            <option value="<?= $r ?>"><?= $r ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label-glow">Highest Rank</label>
                                        <select name="player_highest_rank_7" class="form-select form-select-dark">
                                            <option value="">Select...</option>
                                            <?php foreach ($ranks as $r): ?>
                                            <option value="<?= $r ?>"><?= $r ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                        </div><!-- END substituteSection -->

                        <div class="d-flex justify-content-between mt-4">
                            <button type="button" class="btn-glow" onclick="toggleSub()" id="subToggle">
                                <i class="bi bi-person-plus me-1"></i> Add Substitute
                            </button>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-light" onclick="nextStep(1)">
                                    <i class="bi bi-arrow-left me-1"></i> Back
                                </button>
                                <button type="button" class="btn-glow" onclick="nextStep(3)">
                                    Next <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>

                    </div><!-- glass-card -->
                </div><!-- col -->
            </div><!-- row -->
        </div><!-- form-step -->

        <!-- Step 3: Payment -->
        <div class="form-step" data-step="3">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="glass-card">
                        <h4 class="text-gradient mb-4"><i class="bi bi-credit-card me-2"></i>Payment</h4>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label-glow">Payment Method *</label>
                                <select name="payment_method" id="paymentMethod" class="form-select form-select-dark" required>
                                    <option value="">Select...</option>
                                    <option value="BCA">BCA - A/N Rangga Danuarta (6830841685)</option>
                                    <option value="DANA">DANA - A/N ABI SURYO NEGORO (085719630624)</option>
                                    <option value="GOPAY">Gopay - A/N ABI SURYO NEGORO (085719630624)</option>
                                </select>
                                <div id="paymentInfo" class="mt-3 text-info" style="display:none;">
                                    <strong>Info Pembayaran:</strong>
                                    <div id="paymentText"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-glow">Sender Name *</label>
                                <input type="text" name="sender_name" class="form-control form-control-dark" required placeholder="Nama pengirim">
                            </div>
                            <div class="col-12">
                                <label class="form-label-glow">Upload Proof of Payment *</label>
                                <div class="file-upload-area" id="paymentUploadArea" style="position:relative;">
                                    <i class="bi bi-cloud-arrow-up d-block"></i>
                                    <p id="uploadLabel">Drag & drop atau klik untuk upload bukti pembayaran</p>
                                    <small class="text-muted">Format: JPG, PNG, PDF (max 2MB)</small>
                                    <input type="file" name="payment_proof" accept="image/*,.pdf" id="paymentInput" style="position:absolute;top:0;left:0;width:100%;height:100%;opacity:0;cursor:pointer;">
                                </div>
                                <img class="payment-preview" id="paymentPreview">
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mt-4">
                            <button type="button" class="btn btn-outline-light" onclick="nextStep(2)">
                                <i class="bi bi-arrow-left me-1"></i> Back
                            </button>
                            <button type="button" class="btn-glow" onclick="nextStep(4)">
                                Next <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 4: Confirm -->
        <div class="form-step" data-step="4">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="glass-card">
                        <h4 class="text-gradient mb-4"><i class="bi bi-shield-check me-2"></i>Confirmation</h4>
                        <div class="form-check form-check-custom mb-3">
                            <input type="checkbox" name="agree_rules" class="form-check-input" id="agreeRules" required>
                            <label class="form-check-label" for="agreeRules">
                                Saya menyetujui semua <a href="#rules" class="text-gradient">Rules & Regulations</a> turnamen ini.
                            </label>
                        </div>
                        <div class="form-check form-check-custom mb-4">
                            <input type="checkbox" class="form-check-input" id="agreeOrganizer" required>
                            <label class="form-check-label" for="agreeOrganizer">
                                Saya menyetujui bahwa keputusan panitia bersifat final dan tidak dapat diganggu gugat.
                            </label>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-light" onclick="nextStep(3)">
                                <i class="bi bi-arrow-left me-1"></i> Back
                            </button>
                            <button type="submit" class="btn-gold px-4" id="submitBtn">
                                <i class="bi bi-send me-1"></i> SUBMIT REGISTRATION
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        </form>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<style>
    .input-error {
        border-color: #dc3545 !important;
        box-shadow: 0 0 0 2px rgba(220, 53, 69, 0.35) !important;
    }
    .field-error {
        color: #ff6b6b;
        font-size: 0.8rem;
        margin-top: 4px;
    }
    #validationToast {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        z-index: 9999;
        background: rgba(220, 53, 69, 0.92);
        color: #fff;
        padding: .75rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        backdrop-filter: blur(8px);
        box-shadow: 0 4px 24px rgba(0,0,0,.4);
        transition: opacity .4s;
        opacity: 0;
        pointer-events: none;
    }
</style>

<div id="validationToast"></div>

<script>
// ─── Toast Notification ───────────────────────────────────────────────────────
function showToast(msg) {
    const toast = document.getElementById('validationToast');
    toast.textContent = msg;
    toast.style.opacity = '1';
    clearTimeout(toast._timeout);
    toast._timeout = setTimeout(() => { toast.style.opacity = '0'; }, 3000);
}

// ─── Validate Step ────────────────────────────────────────────────────────────
function validateStep(step) {
    let valid = true;
    let firstInvalid = null;

    const stepEl = document.querySelector(`.form-step[data-step="${step}"]`);

    // Reset error state
    stepEl.querySelectorAll('.field-error').forEach(el => el.remove());
    stepEl.querySelectorAll('.input-error').forEach(el => el.classList.remove('input-error'));

    // Validate required fields (skip substitute players 6 & 7)
    const fields = stepEl.querySelectorAll('input[required], select[required], textarea[required]');
    fields.forEach(field => {
        const name = field.getAttribute('name') || '';
        if (name.endsWith('_6') || name.endsWith('_7')) return;

        if (!field.value.trim()) {
            valid = false;
            field.classList.add('input-error');

            const existingErr = field.parentNode.querySelector('.field-error');
            if (!existingErr) {
                const msg = document.createElement('small');
                msg.className = 'field-error d-block';
                msg.textContent = 'Field ini wajib diisi';
                field.parentNode.appendChild(msg);
            }

            if (!firstInvalid) firstInvalid = field;
        }
    });

    // Extra validation for step 3: payment proof file
    if (step === 3) {
        const paymentInput = document.getElementById('paymentInput');
        const uploadArea   = document.getElementById('paymentUploadArea');
        if (!paymentInput.files || paymentInput.files.length === 0) {
            valid = false;
            uploadArea.style.borderColor = '#dc3545';
            uploadArea.style.boxShadow   = '0 0 0 2px rgba(220,53,69,0.35)';
            if (!firstInvalid) firstInvalid = uploadArea;
        } else {
            uploadArea.style.borderColor = '';
            uploadArea.style.boxShadow   = '';
        }
    }

    if (!valid) {
        if (firstInvalid) firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
        showToast('Harap lengkapi semua field yang wajib diisi!');
    }

    return valid;
}

// ─── Wizard Navigation ────────────────────────────────────────────────────────
function nextStep(step) {
    const currentStep = parseInt(document.querySelector('.form-step.active').dataset.step);

    // Only validate when moving forward
    if (step > currentStep) {
        if (!validateStep(currentStep)) return;
    }

    document.querySelectorAll('.form-step').forEach(el => el.classList.remove('active'));
    document.querySelector(`.form-step[data-step="${step}"]`).classList.add('active');

    document.querySelectorAll('.wizard-step').forEach(el => {
        const s = parseInt(el.dataset.step);
        el.classList.remove('active', 'completed');
        if (s < step) el.classList.add('completed');
        if (s === step) el.classList.add('active');
    });

    document.querySelectorAll('.wizard-connector').forEach((el, i) => {
        el.classList.toggle('active', i < step - 1);
    });

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// ─── Toggle Substitute ────────────────────────────────────────────────────────
function toggleSub() {
    const sec = document.getElementById('substituteSection');
    const btn = document.getElementById('subToggle');
    const cnt = document.getElementById('playerCount');

    if (sec.style.display === 'none') {
        sec.style.display = 'block';
        btn.innerHTML = '<i class="bi bi-person-dash me-1"></i> Remove Substitute';
        cnt.value = '7';
    } else {
        sec.style.display = 'none';
        btn.innerHTML = '<i class="bi bi-person-plus me-1"></i> Add Substitute';
        cnt.value = '5';
    }
}

// ─── Logo Preview ─────────────────────────────────────────────────────────────
document.getElementById('logoInput')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('logoPreview');
    if (file) {
        // Check file size (max 5MB)
        if (file.size > 5 * 1024 * 1024) {
            showToast('Logo terlalu besar! Maksimal 5MB.');
            this.value = '';
            preview.style.display = 'none';
            return;
        }
        const reader = new FileReader();
        reader.onload = function(ev) {
            preview.src = ev.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});

// ─── Payment Proof Preview ────────────────────────────────────────────────────
document.getElementById('paymentInput')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview    = document.getElementById('paymentPreview');
    const uploadArea = document.getElementById('paymentUploadArea');
    const label      = document.getElementById('uploadLabel');

    if (file) {
        // Check file size (max 2MB)
        if (file.size > 2 * 1024 * 1024) {
            showToast('File bukti pembayaran terlalu besar! Maksimal 2MB.');
            this.value = '';
            label.textContent = 'Drag & drop atau klik untuk upload bukti pembayaran';
            preview.style.display = 'none';
            return;
        }

        // Reset error style on upload
        uploadArea.style.borderColor = '';
        uploadArea.style.boxShadow   = '';
        label.textContent = file.name;

        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(ev) {
                preview.src = ev.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            preview.style.display = 'none';
        }
    }
});

// ─── Drag & Drop ──────────────────────────────────────────────────────────────
const uploadArea = document.getElementById('paymentUploadArea');
if (uploadArea) {
    ['dragenter', 'dragover'].forEach(evt => {
        uploadArea.addEventListener(evt, e => { e.preventDefault(); uploadArea.classList.add('dragover'); });
    });
    ['dragleave', 'drop'].forEach(evt => {
        uploadArea.addEventListener(evt, e => { e.preventDefault(); uploadArea.classList.remove('dragover'); });
    });
}

// ─── Payment Info Display ─────────────────────────────────────────────────────
document.getElementById('paymentMethod')?.addEventListener('change', function() {
    const infoBox = document.getElementById('paymentInfo');
    const text    = document.getElementById('paymentText');
    const method  = this.value;

    if (method === 'BCA') {
        infoBox.style.display = 'block';
        text.innerHTML = 'Bank BCA<br>A/N: RANGGA DANUARTA<br>No Rek: 6830841685';
    } else if (method === 'DANA') {
        infoBox.style.display = 'block';
        text.innerHTML = 'DANA<br>A/N: ABI SURYO NEGORO<br>No: 085719630624';
    } else if (method === 'GOPAY') {
        infoBox.style.display = 'block';
        text.innerHTML = 'GoPay<br>A/N: ABI SURYO NEGORO<br>No: 085719630624';
    } else {
        infoBox.style.display = 'none';
    }
});

// ─── Prevent Double Submit & Full Validation ─────────────────────────────────
document.getElementById('regForm')?.addEventListener('submit', function(e) {
    e.preventDefault();

    // Validate ALL steps before final submit
    for (let s = 1; s <= 3; s++) {
        if (!validateStep(s)) {
            nextStep(s);
            showToast('Ada field yang belum lengkap di Step ' + s + '!');
            return;
        }
    }

    // Validate step 4 checkboxes
    const agreeRules     = document.getElementById('agreeRules');
    const agreeOrganizer = document.getElementById('agreeOrganizer');

    if (!agreeRules.checked || !agreeOrganizer.checked) {
        showToast('Harap centang semua persetujuan sebelum submit!');
        return;
    }

    // Check file sizes one final time
    const paymentFile = document.getElementById('paymentInput').files[0];
    if (paymentFile && paymentFile.size > 2 * 1024 * 1024) {
        nextStep(3);
        showToast('File bukti pembayaran terlalu besar! Maksimal 2MB.');
        return;
    }

    const logoFile = document.getElementById('logoInput').files[0];
    if (logoFile && logoFile.size > 5 * 1024 * 1024) {
        nextStep(1);
        showToast('Logo terlalu besar! Maksimal 5MB.');
        return;
    }

    // All valid — submit natively (bypass event listener)
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-esports d-inline-block me-2" style="width:20px;height:20px;border-width:2px;"></span> Processing...';
    HTMLFormElement.prototype.submit.call(this);
});
</script>
<?= $this->endSection() ?>