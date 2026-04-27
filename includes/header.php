<?php
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CARZEEL | Boutique</title>
    <link rel="stylesheet" href="css/styles.css">
    <script src="js/app.js" defer></script>
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="index.php" class="brand">CARZEEL</a>
        <nav>
            <a href="index.php">Produits</a>
            <a href="cart.php">Panier</a>
            <?php if (isAuthenticated()): ?>
                <span class="nav-item">Bonjour, <?= htmlspecialchars($_SESSION['user']['name']) ?></span>
                <?php if (isAdmin()): ?>
                    <a href="admin/dashboard.php">Admin</a>
                <?php endif; ?>
                <a href="logout.php">Déconnexion</a>
            <?php else: ?>
                <a href="login.php">Connexion</a>
                <a href="register.php">Inscription</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
    <?php flash(); ?>
