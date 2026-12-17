<?php
// src/Model/Product.php

final class Product
{
    public function __construct(
        private int $id,
        private string $name,
        private float $price,
        private int $categoryId
    ) {
        // Проверка некорректного конструктора (ТЗ пункт 10)
        if ($id <= 0) {
            throw new InvalidArgumentException("ID должен быть положительным.");
        }
        if (trim($name) === '') {
            throw new InvalidArgumentException("Название товара не может быть пустым.");
        }
        if ($price < 0) {
            throw new InvalidArgumentException("Цена не может быть отрицательной.");
        }
    }

    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getPrice(): float { return $this->price; }
    public function getCategoryId(): int { return $this->categoryId; }

    // Предметный метод 1: Форматирование цены
    public function getFormattedPrice(): string
    {
        return number_format($this->price, 0, ',', ' ') . ' ₽';
    }

    // Предметный метод 2: Цена со скидкой
    public function getDiscountedPrice(int $percent): float
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException("Скидка должна быть от 0 до 100.");
        }
        return $this->price * (1 - $percent / 100);
    }

    // Предметный метод 3: Является ли товар дорогим (больше 1000)
    public function isExpensive(float $threshold = 1000): bool
    {
        return $this->price > $threshold;
    }

    // Предметный метод 4: Сравнение цен
    public function isMoreExpensiveThan(Product $other): bool
    {
        return $this->price > $other->price;
    }
}