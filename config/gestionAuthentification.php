<?php

ini_set('session.use_strict_mode', 1);

session_set_cookie_params([
    'lifetime' => 0,

    'secure' => false,

    'httponly' => true,
    'samesite' => 'Lax'
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function connecter_utilisateur(int $utilisateurId): void
{
    session_regenerate_id(true);

    $_SESSION['utilisateurId'] = $utilisateurId;
}

function est_connecte(): bool
{
    return isset($_SESSION['utilisateurId']);
}

function deconnecter_utilisateur(): void
{
    $_SESSION = [];

    session_destroy();
}