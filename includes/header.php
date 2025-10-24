<?php
if (!defined('APP_INIT')) {
    define('APP_INIT', true);
}
$basePath = '/sami-constructions/';

// Récupération du chemin de la page actuelle
$currentPage = $_SERVER['REQUEST_URI'];
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>SAMI Constructions</title>
    <meta name="description" content="Construction de maisons individuelles - Qualité, savoir-faire et accompagnement complet." />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="<?= $basePath ?>assets/css/style.css" />
</head>

<body>
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="<?= $basePath ?>" aria-label="SAMI Constructions - Accueil">
                <img src="<?= $basePath ?>assets/images/logo/logo.webp" alt="SAMI Constructions" class="brand-logo" />
            </a>
            <nav class="site-nav" aria-label="Navigation principale">
                <button class="nav-toggle" aria-expanded="false" aria-controls="primary-menu">Menu</button>
                <ul id="primary-menu" class="nav-list">
                    <li><a href="<?= $basePath ?>" class="<?= $currentPage === $basePath || $currentPage === '/sami-constructions/index.php' ? 'active' : '' ?>">Accueil</a></li>
                    <li><a href="<?= $basePath ?>pages/our-projects.php" class="<?= str_contains($currentPage, 'our-projects.php') ? 'active' : '' ?>">Nos projets</a></li>
                    <li><a href="<?= $basePath ?>pages/services.php" class="<?= str_contains($currentPage, 'services.php') ? 'active' : '' ?>">Services</a></li>
                    <li><a href="<?= $basePath ?>pages/our-process.php" class="<?= str_contains($currentPage, 'our-process.php') ? 'active' : '' ?>">Notre processus</a></li>
                    <li><a href="<?= $basePath ?>pages/about.php" class="<?= str_contains($currentPage, 'about.php') ? 'active' : '' ?>">À propos</a></li>
                    <li><a class="btn btn-primary <?= str_contains($currentPage, 'contact.php') ? 'active' : '' ?>" href="<?= $basePath ?>pages/contact.php">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="site-main">