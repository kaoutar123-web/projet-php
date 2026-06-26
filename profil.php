<?php

require_once __DIR__ . '/config/bdd.php';
require_once __DIR__ . '/config/gestionAuthentification.php';

if (!est_connecte()) {
    header('Location: connexion.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    deconnecter_utilisateur();

    header('Location: connexion.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT uti_pseudo, uti_email
    FROM t_utilisateur_uti
    WHERE uti_id = ?
");

$stmt->execute([
    $_SESSION['utilisateurId']
]);

$utilisateur = $stmt->fetch();

require_once 'templates/header.php';
?>
<div class="profile-card">
<h2>Profil</h2>

<p>
    <strong>Pseudo :</strong>
    <?= htmlspecialchars(
        $utilisateur['uti_pseudo'],
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    ) ?>
</p>

<p>
    <strong>Email :</strong>
    <?= htmlspecialchars(
        $utilisateur['uti_email'],
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    ) ?>
</p>

<form method="POST">
    <button type="submit">
        Déconnexion
    </button>
</form>
</div>
<?php require_once 'templates/footer.php'; ?>