<?php
helper('slimmy');
$catalog = $catalog ?? [];
$loggedIn = session()->get('logged_in');
$prefix = session()->get('s_account_prefix');
$role = session()->get('role');
$isGuest = $isGuest ?? false;
$cartCount = 0;
if ($loggedIn && $role !== 'admin') {
    $cartCount = (new \App\Models\CartModel())->countForUser((int) session()->get('user_id'));
}
$homeLink = $loggedIn ? ($role === 'admin' ? '/admin' : '/dashboard') : '/';
?>
<header>
    <div class="container header-content">
        <a href="<?= $homeLink ?>" class="logo"><img src="<?= esc(brand_logo_url()) ?>" alt="" class="logo-img"><?= esc($settings['store_name']) ?></a>
        <nav class="nav-links">
            <?php if ($isGuest): ?>
                <a href="/layanan">Layanan</a>
                <?php if (! empty($catalog)): ?>
                <div class="dropdown">
                    <a href="#">Kategori <i data-lucide="chevron-down" style="width:14px;height:14px;"></i></a>
                    <div class="dropdown-menu">
                        <?php foreach ($catalog as $hub): ?>
                            <a href="/layanan#hub-<?= $hub['id'] ?>"><?= esc($hub['name']) ?></a>
                            <?php foreach ($hub['children'] ?? [] as $group): ?>
                                <a href="/layanan#group-<?= $group['id'] ?>" style="padding-left:24px;font-size:0.85rem;">↳ <?= esc($group['name']) ?></a>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
                <a href="/kontak">Kontak</a>
                <a onclick="openModal('loginModal')" class="btn btn-outline" style="padding:6px 12px;">Login</a>
                <a onclick="openModal('registerModal')" class="btn" style="padding:6px 12px;font-size:0.9rem;">S-Account</a>
            <?php else: ?>
                <?php if ($role === 'admin'): ?>
                    <a href="/admin">Admin Dashboard</a>
                <?php else: ?>
                    <a href="/dashboard">Dashboard</a>
                    <a href="/dashboard#cart">Keranjang<?php if ($cartCount > 0): ?><span class="cart-badge"><?= $cartCount ?></span><?php endif; ?></a>
                <?php endif; ?>
                <div class="dropdown">
                    <a href="#" style="color:#fff;font-weight:500;">
                        <i data-lucide="user" style="width:16px;height:16px;"></i>
                        <?= esc($prefix) ?>
                    </a>
                    <div class="dropdown-menu">
                        <?php if ($role === 'admin'): ?>
                            <a href="/admin">Admin Panel</a>
                        <?php else: ?>
                            <a href="/dashboard">Client Dashboard</a>
                            <a href="/dashboard#orders">Pesanan Saya</a>
                        <?php endif; ?>
                        <a href="/auth/logout">Logout</a>
                    </div>
                </div>
            <?php endif; ?>
        </nav>
    </div>
</header>
