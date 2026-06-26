<?php
require_once __DIR__ . '/../config/config.php';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    <title><?= $pageTitre ?? 'Mon site' ?></title>

    <meta
        name="description"
        content="<?= $metaDescription ?? 'Description par défaut' ?>"
    >

    <link
        rel="stylesheet"
        href="<?= BASE_URL ?>/assets/style.css"
    >
</head>

<body>

<header>

    <div class="logo">
        <h1>Projet Progressif</h1>
    </div>

    <nav>
        <ul>
            <li>
                <a href="<?= BASE_URL ?>/index.php">
                    Accueil
                </a>
            </li>

            <li>
                <a href="<?= BASE_URL ?>/contact.php">
                    Contact
                </a>
            </li>

            <li>
                <a href="<?= BASE_URL ?>/profil.php">
                    Profil
                </a>
            </li>
        </ul>
    </nav>

    <div class="auth-buttons">

        <a
            href="<?= BASE_URL ?>/connexion.php"
            class="login"
        >
            Connexion
        </a>

        <a
            href="<?= BASE_URL ?>/inscription.php"
            class="register"
        >
            Inscription
        </a>

    </div>

</header>

<main>