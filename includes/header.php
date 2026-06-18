<?php
$days = [
    1 => 'lundi',
    2 => 'mardi',
    3 => 'mercredi',
    4 => 'jeudi',
    5 => 'vendredi',
    6 => 'samedi',
    7 => 'dimanche',
];

$months = [
    1 => 'janvier',
    2 => 'février',
    3 => 'mars',
    4 => 'avril',
    5 => 'mai',
    6 => 'juin',
    7 => 'juillet',
    8 => 'août',
    9 => 'septembre',
    10 => 'octobre',
    11 => 'novembre',
    12 => 'décembre',
];

$now = new DateTimeImmutable('now');
$calendarLabel = sprintf(
    '%s %d %s %d',
    $days[(int) $now->format('N')],
    (int) $now->format('j'),
    $months[(int) $now->format('n')],
    (int) $now->format('Y')
);
?>

<div class="topbar">
   <?php echo htmlspecialchars($calendarLabel, ENT_QUOTES, 'UTF-8'); ?>
</div>

<div class="site-header container">
    <a class="brand" href="index.php" aria-label="Retour à l'accueil">
        <span class="brand-mark">YB</span>
        <span class="brand-text">
            <strong>Yoanna Boutique</strong>
            <small>Maison insectes & cadeaux</small>
        </span>
    </a>

    <nav class="main-nav" aria-label="Navigation principale">
        <a href="index.php">Accueil</a>
        <a href="shop.php">Boutique</a>
        <a href="shopping-cart.php">Panier</a>
        <a href="contact.php">Contact</a>
    </nav>

    <a class="header-action" href="shopping-cart.php">Voir le panier</a>
</div>

