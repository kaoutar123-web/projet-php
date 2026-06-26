<?php

require_once __DIR__ . '/config/bdd.php';
require_once __DIR__ . '/config/gestionAuthentification.php';

if (est_connecte()) {
    header('Location: profil.php');
    exit;
}

require_once 'templates/header.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $pseudo = trim($_POST['connexion_pseudo']);
    $mdp = $_POST['connexion_motDePasse'];

    $stmt = $pdo->prepare("
        SELECT * FROM t_utilisateur_uti
        WHERE uti_pseudo = ?
    ");

    $stmt->execute([$pseudo]);

    $user = $stmt->fetch();

    if ($user && password_verify($mdp, $user['uti_motdepasse'])) {

        connecter_utilisateur((int)$user['uti_id']);

        header('Location: profil.php');
        exit;

    } else {

        $message = "❌ Identifiants incorrects";

    }
}
?>

<div class="form-container">

<h2>Connexion</h2>

<form method="POST">
    <input
        name="connexion_pseudo"
        required
        minlength="2"
        maxlength="255"
        placeholder="Pseudo"
    >

    <input
        name="connexion_motDePasse"
        required
        minlength="8"
        maxlength="72"
        type="password"
        placeholder="Mot de passe"
    >

    <button type="submit">Se connecter</button>
</form>

<p><?= $message ?></p>

<a href="inscription.php">Créer un compte</a>

</div>
<?php require_once 'templates/footer.php'; ?>