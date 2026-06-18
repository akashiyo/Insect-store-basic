<?php
session_start();

if (isset($_SESSION['user'])) {
    header('Location: shopping-cart.php');
    exit();
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = 'toto';
    $password = 'admin';

    if (($_POST['username'] ?? '') === $username && ($_POST['password'] ?? '') === $password) {
        $_SESSION['user'] = $username;
        header('Location: shopping-cart.php');
        exit();
    }

    $error = 'Identifiants incorrects.';
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yoanna Boutique - Accueil</title>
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
            <p class="eyebrow">Boutique d'insectes</p>
            <h1 class="hero-title">Venez découvrir notre sélection</h1>
            <p class="hero-text">
                Des insectes en tout genre pour tous les goûts et les usages.
            </p>
            <div class="hero-actions">
                <a class="btn" href="shop.php">Découvrir la boutique</a>
                <a class="btn secondary" href="contact.php">Nous contacter</a>
            </div>
            <div class="hero-highlights">
                <div class="highlight"><strong>+11 produits</strong><span>dans notre catalogue</span></div>
                <div class="highlight"><strong>Origine éthique</strong><span>et garantie 2 semaines</span></div>
                <div class="highlight"><strong>Site responsive</strong><span>pour passer commande sur mobile</span></div>
            </div>
        </div>
        <div class="hero-visual" aria-hidden="true">
            <div class="visual-tagline">
                <span class="eyebrow">Collection de saison</span>
                <p>Les produits sont choisis pour leur qualité et leur originalité.</p>
            </div>
        </div>
    </section>

    <section class="section-card">
        <h2 class="section-title">Accès client</h2>
        <p class="section-lead">Veuillez vous connecter pour accéder au panier, le catalogue est libre d'accès cependant.</p>
        <div class="login-card">
            <?php if ($error !== null): ?>
                <p class="badge" style="background:#fff3ea;color:#9b4d00;"> <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?> </p>
            <?php endif; ?>
            <form method="post" action="" id="conx">
                <div>
                    <label for="username">Nom d'utilisateur</label>
                    <input type="text" id="username" name="username" autocomplete="username" required>
                </div>
                <div>
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" autocomplete="current-password" required>
                </div>
                <button type="submit">Se connecter</button>
            </form>
        </div>
    </section>

</main>

<footer>
    <?php require __DIR__ . '/includes/footer.php'; ?>
</footer>

</body>
</html>
