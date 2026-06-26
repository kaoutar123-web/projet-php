<?php
$pageTitre = 'Contact';
$metaDescription = 'Page contact';

require_once 'traitements/traitement-contact.php';
require_once 'templates/header.php';

$nomSafe = htmlspecialchars($anciennesValeurs['nom'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$prenomSafe = htmlspecialchars($anciennesValeurs['prenom'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$emailSafe = htmlspecialchars($anciennesValeurs['email'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$messageSafe = htmlspecialchars($anciennesValeurs['message'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<div class="form-container">
<h2>Contact</h2>

<form method="POST">

    <label>Nom</label>
    <input type="text" name="nom" required minlength="2" maxlength="255" value="<?= $nomSafe ?>">
    <div><?= $erreurs['nom'] ?? '' ?></div>

    <label>Prénom</label>
    <input type="text" name="prenom" minlength="2" maxlength="255" value="<?= $prenomSafe ?>">
    <div><?= $erreurs['prenom'] ?? '' ?></div>

    <label>Email</label>
    <input type="email" name="email" required value="<?= $emailSafe ?>">
    <div><?= $erreurs['email'] ?? '' ?></div>

    <label>Message</label>
    <textarea name="message" required minlength="10" maxlength="3000"><?= $messageSafe ?></textarea>
    <div><?= $erreurs['message'] ?? '' ?></div>

    <button type="submit">Envoyer</button>

    <div><?= $messageGlobal ?></div>

</form>
</div>
<?php require_once 'templates/footer.php'; ?>