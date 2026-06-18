<?php
session_start();
require_once __DIR__ . '/produits/1.php';

$products = loadCatalogueProducts();
$productIndex = [];

foreach ($products as $product) {
    $productIndex[$product['id']] = $product;
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_GET['add']) && isset($productIndex[$_GET['add']])) {
    $productId = $_GET['add'];
    $_SESSION['cart'][$productId] = ($_SESSION['cart'][$productId] ?? 0) + 1;
    header('Location: shopping-cart.php?added=' . urlencode($productId));
    exit();
}

if (isset($_GET['remove']) && isset($_SESSION['cart'][$_GET['remove']])) {
    $productId = $_GET['remove'];
    $_SESSION['cart'][$productId]--;

    if ($_SESSION['cart'][$productId] <= 0) {
        unset($_SESSION['cart'][$productId]);
    }

    header('Location: shopping-cart.php');
    exit();
}

if (isset($_GET['clear'])) {
    $_SESSION['cart'] = [];
    header('Location: shopping-cart.php?cleared=1');
    exit();
}

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yoanna Boutique - Panier</title>
    <link rel="stylesheet" href="./css/css.css">
    <link rel="stylesheet" href="./css/bootstrap-grid.css">
</head>

<body>

<header>
    <?php require __DIR__ . '/includes/header.php'; ?>
</header>

<main class="container">
    <section class="cart-card">
        <h1 class="page-title">Votre panier</h1>
        <p class="section-lead">La sélection reste simple, mais le panier gère déjà des ajouts, des quantités et un sous-total.</p>

        <?php if (isset($_GET['added'])): ?>
            <p class="badge">Produit ajouté au panier.</p>
        <?php endif; ?>

        <?php if (empty($_SESSION['cart'])): ?>
            <div class="empty-state">
                <strong>Vous avez sélectionné :</strong>
                <p>Aucun article n'est encore enregistré dans le panier.</p>
            </div>
        <?php else: ?>
            <?php
            $cartItems = [];
            $cartTotal = 0.0;

            foreach ($_SESSION['cart'] as $productId => $quantity) {
                if (!isset($productIndex[$productId])) {
                    continue;
                }

                $product = $productIndex[$productId];
                preg_match('/\d+(?:[\.,]\d+)?/', $product['price'], $matches);
                $unitPrice = isset($matches[0]) ? (float) str_replace(',', '.', $matches[0]) : 0.0;
                $lineTotal = $unitPrice * $quantity;
                $cartTotal += $lineTotal;
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'lineTotal' => $lineTotal,
                ];
            }
            ?>

            <div class="catalog-grid">
                <?php foreach ($cartItems as $item): ?>
                    <?php $product = $item['product']; ?>
                    <article class="product-card">
                        <div class="product-media">
                            <img src="<?php echo htmlspecialchars(resolveProductImage($product['image']), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="product-body">
                            <h3><?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <p><?php echo htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <div class="product-meta">
                                <span class="price"><?php echo htmlspecialchars(normalizePrice($product['price']), ENT_QUOTES, 'UTF-8'); ?></span>
                                <span>Qté <?php echo (int) $item['quantity']; ?></span>
                            </div>
                            <div class="card-actions">
                                <a class="btn secondary" href="shopping-cart.php?remove=<?php echo urlencode($product['id']); ?>">Retirer</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="section-card">
                <div class="product-meta">
                    <span>Total estimé</span>
                    <span class="price"><?php echo number_format($cartTotal, 2, ',', ' '); ?> €</span>
                </div>
                <div class="section-actions">
                    <a class="btn" href="shop.php">Continuer vos achats</a>
                    <a class="btn secondary" href="shopping-cart.php?clear=1">Vider le panier</a>
                </div>
            </div>
        <?php endif; ?>

        <div class="section-actions">
            <form method="get" action="">
                <button type="submit" id="déco" name="logout" value="1">Déconnexion</button>
            </form>
        </div>
    </section>
</main>

<footer>
    <?php require __DIR__ . '/includes/footer.php'; ?>
</footer>

</body>
</html>