<section>
    <h1><?= htmlspecialchars((string)$title, ENT_QUOTES, 'UTF-8') ?></h1>

    <?php if (empty($products)): ?>
        <p class="empty">В каталоге пока нет товаров.</p>
    <?php else: ?>
        <div class="catalog-grid">
            <?php foreach ($products as $product): ?>
                <article class="card">
                    <h2><?= htmlspecialchars((string)$product['title'], ENT_QUOTES, 'UTF-8') ?></h2>
                    <p class="price"><?= (int)$product['price'] ?> ₽</p>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>