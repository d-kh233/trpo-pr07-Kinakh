<?php
/**
 * @var string $storeName
 * @var string $tagline
 * @var array $benefits
 */
?>


<section class="about">
    <h1><?= htmlspecialchars((string)$title, ENT_QUOTES, 'UTF-8') ?></h1>
    <p><strong><?= htmlspecialchars((string)$storeName, ENT_QUOTES, 'UTF-8') ?></strong> - <?= htmlspecialchars((string)$tagline, ENT_QUOTES, 'UTF-8') ?>.</p>
    <p>Учебный проект интернет-магазина, реализованный на PHP по архитектуре MVC без сторонних фреймворков.</p>
    <?php if (!empty($benefits)): ?>
        <ul>
            <?php foreach ($benefits as $benefit): ?>
                <li><?= htmlspecialchars((string)$benefit, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>