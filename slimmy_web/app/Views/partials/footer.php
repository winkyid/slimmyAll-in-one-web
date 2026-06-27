<footer id="contact">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <h4>Kontak Kami</h4>
                <p><i data-lucide="mail" style="width:16px;height:16px;"></i> <?= esc($settings['contact_email']) ?></p>
                <p><i data-lucide="phone" style="width:16px;height:16px;"></i> <?= esc($settings['whatsapp']) ?></p>
                <p><i data-lucide="map-pin" style="width:16px;height:16px;"></i> <?= esc($settings['address']) ?></p>
            </div>
            <div class="footer-col">
                <h4>Sosial Media</h4>
                <p><i data-lucide="message-circle" style="width:16px;height:16px;"></i> <?= esc($settings['social_media']) ?></p>
            </div>
            <div class="footer-col">
                <h4>Informasi Tambahan</h4>
                <p><?= esc($settings['terms_condition']) ?></p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= esc($settings['store_name']) ?>. All rights reserved.</p>
            <p>Linear-inspired dark UI</p>
        </div>
    </div>
</footer>
