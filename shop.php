<?php
require_once __DIR__ . '/produits/1.php';
$products = loadCatalogueProducts();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yoanna Boutique - Boutique</title>
    <link rel="stylesheet" href="./css/css.css">
    <link rel="stylesheet" href="./css/bootstrap-grid.css">
</head>

<body>

<header>
    <?php require __DIR__ . '/includes/header.php'; ?>
</header>

<main class="container">
    <section class="hero">
        <div class="hero-copy">
            <p class="eyebrow">Catalogue</p>
            <h1 class="hero-title">Découvrez une variété d'insectes pour vous ou vos proches.</h1>
            <div class="hero-actions">
                <a class="btn" href="shopping-cart.php">Aller au panier</a>
                <a class="btn secondary" href="contact.php">Besoin d'aide ?</a>
            </div>
        </div>
        <div class="hero-visual" aria-hidden="true">
            <div class="visual-tagline">
                <span class="eyebrow">Origine</span>
                <p class="muted">Les produits viennent d'élevages éthiques et sont garantis 2 semaines.</p>
            </div>
        </div>
    </section>

    <?php renderProductGrid($products, 'Produits du moment', 'Le CSV alimente le catalogue, ce qui rend l’évolution du site plus simple.'); ?>
</main>

<footer>
    <?php require __DIR__ . '/includes/footer.php'; ?>
</footer>

</body>
</html>


