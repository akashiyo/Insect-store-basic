<?php

function loadCatalogueProducts(): array
{
    $csvPath = __DIR__ . '/../ressources.csv';
    $products = [];

    if (!is_readable($csvPath)) {
        return $products;
    }

    if (($handle = fopen($csvPath, 'r')) === false) {
        return $products;
    }

    fgetcsv($handle);

    while (($row = fgetcsv($handle, 1000, ',')) !== false) {
        if (count($row) < 5) {
            continue;
        }

        $products[] = [
            'id' => trim($row[0]),
            'name' => trim($row[1]),
            'price' => trim($row[2]),
            'description' => trim($row[3]),
            'image' => trim($row[4]),
        ];
    }

    fclose($handle);

    return $products;
}

function resolveProductImage(string $imagePath): string
{
    $normalizedPath = ltrim($imagePath, './');
    $basePath = __DIR__ . '/../' . $normalizedPath;
    $extensions = ['', '.jpg', '.jpeg', '.png', '.webp', '.avif'];

    foreach ($extensions as $extension) {
        $candidate = $basePath . $extension;
        if (is_file($candidate)) {
            return './' . $normalizedPath . $extension;
        }
    }

    return 'images/images.jfif';
}

function getProductById(array $products, string $productId): ?array
{
    foreach ($products as $product) {
        if (($product['id'] ?? '') === $productId) {
            return $product;
        }
    }

    return null;
}

function parsePriceValue(string $price): float
{
    if (preg_match('/\d+(?:[\.,]\d+)?/', $price, $matches)) {
        return (float) str_replace(',', '.', $matches[0]);
    }

    return 0.0;
}

function normalizePrice(string $price): string
{
    if (preg_match('/\d+(?:[\.,]\d+)?/', $price, $matches)) {
        return str_replace('.', ',', $matches[0]) . ' €';
    }

    return trim($price);
}

function renderProductCard(array $product): void
{
    $name = htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8');
    $description = htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8');
    $price = htmlspecialchars(normalizePrice($product['price']), ENT_QUOTES, 'UTF-8');
    $image = htmlspecialchars(resolveProductImage($product['image']), ENT_QUOTES, 'UTF-8');

    echo '<article class="product-card">';
    echo '<div class="product-media"><img src="' . $image . '" alt="' . $name . '"></div>';
    echo '<div class="product-body">';
    echo '<span class="badge">Nouveauté</span>';
    echo '<h3>' . $name . '</h3>';
    echo '<p>' . $description . '</p>';
    echo '<div class="product-meta"><span class="price">' . $price . '</span><span>Livraison rapide</span></div>';
    echo '<div class="card-actions"><a class="btn" href="shopping-cart.php?add=' . urlencode($product['id']) . '">Ajouter</a><a class="btn secondary" href="contact.php">Question ?</a></div>';
    echo '</div>';
    echo '</article>';
}

function renderProductGrid(array $products, string $title, string $lead = ''): void
{
    echo '<section class="section-card">';
    echo '<div class="section-heading">';
    echo '<h2 class="section-title">' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</h2>';
    if ($lead !== '') {
        echo '<p class="section-lead">' . htmlspecialchars($lead, ENT_QUOTES, 'UTF-8') . '</p>';
    }
    echo '</div>';
    echo '<div class="catalog-grid">';

    foreach ($products as $product) {
        renderProductCard($product);
    }

    echo '</div>';
    echo '</section>';
}

