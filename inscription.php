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

    $pseudo = trim($_POST['inscription_pseudo']);
    $email = trim($_POST['inscription_email']);
    $mdp = $_POST['inscription_motDePasse'];
    $mdpConfirm = $_POST['inscription_motDePasse_confirmation'];

    if ($mdp !== $mdpConfirm) {

        $message = "❌ Les mots de passe ne correspondent pas.";

    } else {

        $hash = password_hash($mdp, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            INSERT INTO t_utilisateur_uti
            (uti_pseudo, uti_email, uti_motdepasse)
            VALUES (?, ?, ?)
        ");

        try {

            $stmt->execute([
                $pseudo,
                $email,
                $hash
            ]);

            $message = "✅ Inscription réussie";

        } catch (Exception $e) {

            $message = "❌ Pseudo ou email déjà utilisé";

        }
    }
}
?>
<div class="form-container">
<h2>Inscription</h2>

<form method="POST">

    <input
        name="inscription_pseudo"
        required
        minlength="2"
        maxlength="255"
        placeholder="Pseudo"
    >

    <input
        name="inscription_email"
        required
        type="email"
        placeholder="Email"
    >

    <input
        name="inscription_motDePasse"
        required
        minlength="8"
        maxlength="72"
        type="password"
        placeholder="Mot de passe"
    >

    <input
        name="inscription_motDePasse_confirmation"
        required
        minlength="8"
        maxlength="72"
        type="password"
        placeholder="Confirmation"
    >

    <button type="submit">
        Créer compte
    </button>

</form>

<p><?= $message ?></p>
</div>
<?php require_once 'templates/footer.php'; ?>