<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= view('partials/head_brand') ?>
    <title>Kontak | <?= esc($settings['store_name']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <?= view('partials/styles') ?>
</head>
<body>
    <?= view('partials/header', ['settings' => $settings, 'catalog' => $catalog, 'isGuest' => true]) ?>

    <main class="container guest-page">
        <div class="page-intro">
            <h1>Hubungi Kami</h1>
            <p>Tim Slimmy siap membantu kebutuhan digital dan teknis Anda.</p>
        </div>

        <div class="contact-grid">
            <div class="contact-card">
                <div class="contact-icon"><i data-lucide="mail"></i></div>
                <h3>Email</h3>
                <p><?= esc($settings['contact_email']) ?></p>
            </div>
            <div class="contact-card">
                <div class="contact-icon"><i data-lucide="phone"></i></div>
                <h3>WhatsApp</h3>
                <p><?= esc($settings['whatsapp']) ?></p>
            </div>
            <div class="contact-card">
                <div class="contact-icon"><i data-lucide="map-pin"></i></div>
                <h3>Alamat</h3>
                <p><?= esc($settings['address']) ?></p>
            </div>
            <div class="contact-card">
                <div class="contact-icon"><i data-lucide="message-circle"></i></div>
                <h3>Sosial Media</h3>
                <p><?= esc($settings['social_media']) ?></p>
            </div>
        </div>

        <div class="panel" style="margin-top:32px;">
            <h3 style="font-size:1rem;font-weight:600;margin-bottom:12px;">Syarat & Ketentuan</h3>
            <p style="color:var(--text-muted);line-height:1.7;font-size:0.95rem;"><?= esc($settings['terms_condition']) ?></p>
        </div>
    </main>

    <?= view('partials/footer_compact', ['settings' => $settings]) ?>
    <?= view('partials/modals') ?>
    <?= view('partials/ui') ?>

    <script>
        lucide.createIcons();
        <?php include APPPATH . 'Views/partials/scripts.php'; ?>
    </script>
</body>
</html>
