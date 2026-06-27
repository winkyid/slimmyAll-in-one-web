<?php foreach ($catalog as $hub): ?>
    <div class="hub-block section-anchor" id="hub-<?= $hub['id'] ?>">
        <div class="hub-header category-header">
            <div class="category-icon"><i data-lucide="layers"></i></div>
            <div>
                <h2 class="hub-title"><?= esc($hub['name']) ?></h2>
                <p class="category-desc"><?= esc($hub['description']) ?></p>
            </div>
        </div>

        <?php foreach ($hub['children'] ?? [] as $group): ?>
            <div class="group-block section-anchor" id="group-<?= $group['id'] ?>">
                <h3 class="group-title"><?= esc($group['name']) ?></h3>
                <p class="group-desc"><?= esc($group['description']) ?></p>

                <?php foreach ($group['children'] ?? [] as $leaf): ?>
                    <?php if (empty($leaf['products'])) continue; ?>
                    <div class="leaf-block" id="leaf-<?= $leaf['id'] ?>">
                        <div class="leaf-title"><i data-lucide="chevron-right" style="width:14px;"></i> <?= esc($leaf['name']) ?></div>
                        <div class="grid">
                            <?php foreach ($leaf['products'] as $product): ?>
                                <a href="/product/<?= esc($product['slug']) ?>" class="card">
                                    <?php if (! empty($product['image_url'])): ?>
                                        <img src="<?= esc(product_image($product['image_url'])) ?>" alt="<?= esc($product['name']) ?>" class="card-image">
                                    <?php else: ?>
                                        <div class="card-image-placeholder"><i data-lucide="box" style="width:28px;height:28px;"></i></div>
                                    <?php endif; ?>
                                    <h3><?= esc($product['name']) ?></h3>
                                    <p><?= esc($product['description']) ?: 'Layanan premium dengan hasil pengerjaan terbaik.' ?></p>
                                    <div class="card-footer">
                                        <span class="price-tag"><?= format_price($product['price']) ?></span>
                                        <span class="card-link">Detail <i data-lucide="chevron-right" style="width:14px;height:14px;"></i></span>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php endforeach; ?>
