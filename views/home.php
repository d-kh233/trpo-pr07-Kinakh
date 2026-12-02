<?php
/**
 * @var string $storeName
 * @var string $tagline
 * @var array $benefits
 */
?>

<section class="hero">
    <h1><?= htmlspecialchars((string)$storeName, ENT_QUOTES, 'UTF-8') ?></h1>
    <p class="tagline"><?= htmlspecialchars((string)$tagline, ENT_QUOTES, 'UTF-8') ?></p>
    <a href="/catalog" class="btn">Открыть каталог</a>
</section>

<?php if (!empty($benefits)): ?>
    <section class="benefits">
        <h2>Преимущества</h2>
        <ul class="benefits-list">
            <?php foreach ($benefits as $benefit): ?>
                <li><?= htmlspecialchars((string)$benefit, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>