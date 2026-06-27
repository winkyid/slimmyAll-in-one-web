<div class="modal-overlay" id="loginModal">
    <div class="modal">
        <button class="close-btn" onclick="closeModal('loginModal')"><i data-lucide="x" style="width:20px;"></i></button>
        <div class="modal-header">
            <h2>Welcome Back</h2>
            <p>Login ke S-Account Anda</p>
        </div>
        <div class="modal-body">
            <div class="error-message" id="loginError"></div>
            <form id="loginForm" onsubmit="handleLogin(event)">
                <div class="form-group">
                    <label>Username</label>
                    <div class="input-group">
                        <input type="text" id="loginUsername" required placeholder="username" autocomplete="off">
                        <span class="addon">@scount.com</span>
                    </div>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" class="standard-input" id="loginPassword" required placeholder="••••••••">
                </div>
                <button type="submit" class="btn" style="width:100%;margin-top:10px;">Login</button>
            </form>
            <div class="modal-footer">
                Belum punya akun? <a onclick="switchModal('loginModal','registerModal')">Daftar</a>
            </div>
        </div>
    </div>
</div>

<div class="modal-overlay" id="registerModal">
    <div class="modal">
        <button class="close-btn" onclick="closeModal('registerModal')"><i data-lucide="x" style="width:20px;"></i></button>
        <div class="modal-header">
            <h2>Create S-Account</h2>
            <p>Mulai dengan layanan premium kami</p>
        </div>
        <div class="modal-body">
            <div class="error-message" id="registerError"></div>
            <form id="registerForm" onsubmit="handleRegister(event)">
                <div class="form-group">
                    <label>Username Prefix</label>
                    <div class="input-group">
                        <input type="text" id="registerUsername" required placeholder="username" autocomplete="off">
                        <span class="addon">@scount.com</span>
                    </div>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" class="standard-input" id="registerPassword" required placeholder="••••••••">
                </div>
                <button type="submit" class="btn" style="width:100%;margin-top:10px;">Create Account</button>
            </form>
            <div class="modal-footer">
                Sudah punya akun? <a onclick="switchModal('registerModal','loginModal')">Login</a>
            </div>
        </div>
    </div>
</div>

<div class="modal-overlay" id="otpModal">
    <div class="modal">
        <button class="close-btn" onclick="closeModal('otpModal')"><i data-lucide="x" style="width:20px;"></i></button>
        <div class="modal-header">
            <h2>Verifikasi OTP</h2>
            <p>Kode 6 digit dikirim ke <strong id="otpEmailDisplay"></strong></p>
        </div>
        <div class="modal-body">
            <div class="error-message" id="otpError"></div>
            <div class="success-message" id="otpSuccess"></div>
            <form id="otpForm" onsubmit="handleOTP(event)">
                <input type="hidden" id="otpEmail">
                <div class="form-group">
                    <input type="text" class="standard-input" id="otpCode" required maxlength="6" placeholder="000000" style="text-align:center;font-size:1.5rem;letter-spacing:8px;font-weight:600;font-family:var(--font-mono);">
                </div>
                <button type="submit" class="btn" style="width:100%;">Verify OTP</button>
            </form>
            <div class="modal-footer" style="margin-top:24px;">
                <a onclick="window.open('/auth/mockInbox','_blank')" class="btn btn-outline" style="width:100%;padding:8px;">Buka Simulator OTP (Tab Baru)</a>
            </div>
        </div>
    </div>
</div>

<div class="modal-overlay" id="checkoutModal">
    <div class="modal">
        <button class="close-btn" onclick="closeModal('checkoutModal')"><i data-lucide="x" style="width:20px;"></i></button>
        <div class="modal-header" style="text-align:left;border-bottom:1px solid var(--border-color);margin-bottom:16px;">
            <div style="display:flex;align-items:center;gap:12px;">
                <div style="width:40px;height:40px;border-radius:8px;background:var(--bg-color);display:flex;align-items:center;justify-content:center;border:1px solid var(--border-color);">
                    <i data-lucide="shopping-cart"></i>
                </div>
                <div>
                    <h2>Konfirmasi Pesanan</h2>
                    <p id="checkoutServiceName">Produk</p>
                </div>
            </div>
        </div>
        <div class="modal-body">
            <div class="error-message" id="checkoutError"></div>
            <div class="success-message" id="checkoutSuccess"></div>
            <div style="background:var(--bg-color);border:1px solid var(--border-color);padding:16px;border-radius:8px;margin-bottom:24px;">
                <p style="font-size:0.85rem;color:var(--text-muted);margin-bottom:4px;">Billing Account</p>
                <p style="font-size:0.95rem;font-weight:500;display:flex;align-items:center;gap:8px;">
                    <i data-lucide="user" style="width:14px;height:14px;color:var(--text-muted);"></i>
                    <?php if (session()->get('logged_in')): ?>
                        <?= esc(session()->get('s_account_prefix')) ?>@scount.com
                    <?php else: ?>
                        <span style="color:#ff6b6b">Belum login</span>
                    <?php endif; ?>
                </p>
            </div>
            <form id="checkoutForm" onsubmit="handleCheckout(event)">
                <input type="hidden" id="checkoutServiceId">
                <button type="submit" class="btn" style="width:100%;" <?= ! session()->get('logged_in') ? 'disabled style="opacity:0.5;cursor:not-allowed;"' : '' ?>>
                    Konfirmasi & Proses
                </button>
            </form>
            <?php if (! session()->get('logged_in')): ?>
            <div class="modal-footer">
                <a onclick="switchModal('checkoutModal','loginModal')">Login terlebih dahulu</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
