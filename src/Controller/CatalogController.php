<?php

declare(strict_types=1);

final class CatalogController
{
    public function index(): void
    {
        $products = [
            ['id' => 1, 'title' => 'Учебный набор по алгоритмам', 'price' => 1490],
            ['id' => 2, 'title' => 'Тетрадь для проектирования схем', 'price' => 450],
            ['id' => 3, 'title' => 'Справочник PHP и Web-архитектуры', 'price' => 2100],
        ];

        View::render('catalog', [
            'title' => 'Каталог товаров',
            'products' => $products,
        ]);
    }
}