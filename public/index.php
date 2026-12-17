<?php
// public/index.php

require_once __DIR__ . '/../src/Service/CatalogService.php';

// Настраиваем сервис
$service = new CatalogService();

try {
    $service->loadFromJson(
        __DIR__ . '/../dataset/products.json',
        __DIR__ . '/../dataset/categories.json'
    );
} catch (Throwable $e) {
    echo "<p>Ошибка загрузки данных: " . htmlspecialchars($e->getMessage()) . "</p>";
    exit;
}

// Обработка фильтра через GET-форму (ТЗ пункт 11)
$selectedCategory = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$productsToShow = $selectedCategory > 0
    ? $service->filterByCategory($selectedCategory)
    : $service->getAll();

/**
 * Экранирование вывода (ТЗ пункт 9)
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог товаров (PHP ООП)</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 2rem; background: #f8f9fa; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 1rem; }
        .card { background: white; border-radius: 8px; padding: 1rem; border: 1px solid #ddd; }
        .price { font-weight: bold; color: #2a5bd7; }
        .filter-form { margin-bottom: 1rem; padding: 1rem; background: #fff; border-radius: 8px; border: 1px solid #ddd; }
        .badge { background: #eef2fb; padding: 2px 8px; border-radius: 4px; font-size: 0.8rem; }
    </style>
</head>
<body>
    <h1>Каталог товаров</h1>

    <!-- Форма фильтра (ТЗ пункт 11) -->
    <form class="filter-form" method="GET" action="">
        <label for="category">Категория:</label>
        <select name="category" id="category">
            <option value="0">Все категории</option>
            <?php foreach ($service->getCategories() as $cat): ?>
                <option value="<?= $cat->getId() ?>" <?= $selectedCategory === $cat->getId() ? 'selected' : '' ?>>
                    <?= e($cat->getName()) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Фильтровать</button>
    </form>

    <p><strong>Средняя цена по каталогу:</strong> <?= number_format($service->getAveragePrice(), 0, ',', ' ') ?> ₽</p>

    <div class="grid">
        <?php foreach ($productsToShow as $product): ?>
            <div class="card">
                <h3><?= e($product->getName()) ?></h3>
                <span class="badge"><?= e($service->getCategoryName($product->getCategoryId())) ?></span>
                <p class="price"><?= e($product->getFormattedPrice()) ?></p>
                <p>ID: <?= $product->getId() ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>