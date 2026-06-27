<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>S-Account OTP Simulator</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #0b0c0e; --surface: #161719; --border: #222326; --text: #f2f2f2; --muted: #8a8f98; --accent: #5e6ad2; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: var(--bg); color: var(--text); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .inbox { max-width: 480px; width: 100%; background: var(--surface); border: 1px solid var(--border); border-radius: 12px; overflow: hidden; }
        .header { background: var(--accent); padding: 20px; text-align: center; font-weight: 600; font-size: 0.95rem; }
        .content { padding: 32px; text-align: center; }
        .content p { color: var(--muted); font-size: 0.9rem; margin-bottom: 8px; }
        .otp { font-family: 'JetBrains Mono', monospace; font-size: 2.5rem; font-weight: 600; letter-spacing: 10px; color: var(--accent); margin: 24px 0; padding: 20px 32px; background: var(--bg); border: 1px solid var(--border); border-radius: 8px; display: inline-block; }
        .footer { padding: 16px; text-align: center; font-size: 0.8rem; color: var(--muted); border-top: 1px solid var(--border); }
    </style>
</head>
<body>
    <div class="inbox">
        <div class="header">S-Account Internal Mail Server</div>
        <div class="content">
            <p>Halo <strong style="color:var(--text);"><?= esc(session()->get('mock_email') ?: 'user@scount.com') ?></strong>,</p>
            <p>Berikut kode verifikasi OTP Anda:</p>
            <div class="otp"><?= esc(session()->get('mock_otp') ?: '000000') ?></div>
            <p>Salin kode ini ke form verifikasi di tab utama.</p>
        </div>
        <div class="footer">Simulator OTP &copy; <?= date('Y') ?> Slimmy All In One</div>
    </div>
</body>
</html>
