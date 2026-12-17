<?php
// src/Service/CatalogService.php

require_once __DIR__ . '/../Model/Product.php';
require_once __DIR__ . '/../Model/Category.php';

final class CatalogService
{
    /** @var Product[] */
    private array $products = [];

    /** @var Category[] */
    private array $categories = [];

    public function loadFromJson(string $productsFile, string $categoriesFile): void
    {
        $productsData = json_decode(file_get_contents($productsFile), true);
        $categoriesData = json_decode(file_get_contents($categoriesFile), true);

        // Загружаем категории
        foreach ($categoriesData as $cat) {
            $this->categories[] = new Category((int)$cat['id'], $cat['name']);
        }

        // Загружаем товары
        foreach ($productsData as $prod) {
            $this->products[] = new Product(
                (int)$prod['id'],
                $prod['name'],
                (float)$prod['price'],
                (int)$prod['category_id']
            );
        }
    }

    /** @return Product[] */
    public function getAll(): array
    {
        return $this->products;
    }

    /** @return Category[] */
    public function getCategories(): array
    {
        return $this->categories;
    }

    // Метод фильтрации по категории (ТЗ пункт 8)
    public function filterByCategory(int $categoryId): array
    {
        return array_filter($this->products, function (Product $product) use ($categoryId) {
            return $product->getCategoryId() === $categoryId;
        });
    }

    // Агрегированное значение: средняя цена (ТЗ пункт 8)
    public function getAveragePrice(): float
    {
        if (empty($this->products)) {
            return 0.0;
        }
        $sum = array_reduce($this->products, fn($carry, Product $p) => $carry + $p->getPrice(), 0);
        return $sum / count($this->products);
    }

    // Количество товаров в категории
    public function countByCategory(int $categoryId): int
    {
        return count($this->filterByCategory($categoryId));
    }

    // Получить название категории по ID
    public function getCategoryName(int $categoryId): string
    {
        foreach ($this->categories as $cat) {
            if ($cat->getId() === $categoryId) {
                return $cat->getName();
            }
        }
        return 'Без категории';
    }
}