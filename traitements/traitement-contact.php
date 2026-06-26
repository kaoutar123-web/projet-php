<?php

$erreurs = [];
$messageGlobal = '';
$anciennesValeurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Validation nom
    if (empty($nom)) {
        $erreurs['nom'] = 'Le nom est obligatoire.';
    } elseif (mb_strlen($nom) < 2 || mb_strlen($nom) > 255) {
        $erreurs['nom'] = 'Le nom doit contenir entre 2 et 255 caractères.';
    }

    // Validation prénom
    if (!empty($prenom) && (mb_strlen($prenom) < 2 || mb_strlen($prenom) > 255)) {
        $erreurs['prenom'] = 'Le prénom doit contenir entre 2 et 255 caractères.';
    }

    // Validation email
    if (empty($email)) {
        $erreurs['email'] = 'L’email est obligatoire.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = 'Adresse email invalide.';
    }

    // Validation message
    if (empty($message)) {
        $erreurs['message'] = 'Le message est obligatoire.';
    } elseif (mb_strlen($message) < 10 || mb_strlen($message) > 3000) {
        $erreurs['message'] = 'Le message doit contenir entre 10 et 3000 caractères.';
    }

    if (empty($erreurs)) {

        $destinataire = 'kaoutarchouba@gmail.com';
        $sujet = 'Projet Framework - Formulaire de contact';

        $contenu = "
        <html>
        <head>
            <title>$sujet</title>
        </head>
        <body>
            <h2>Nouveau message de contact</h2>
            <p><strong>Nom :</strong> $nom</p>
            <p><strong>Prénom :</strong> $prenom</p>
            <p><strong>Email :</strong> $email</p>
            <p><strong>Message :</strong></p>
            <p>$message</p>
        </body>
        </html>
        ";

        $headers = "From: $email\r\n";
        $headers .= "To: $destinataire\r\n";
        $headers .= "Subject: $sujet\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "Content-Transfer-Encoding: 8bit\r\n";

        if (mail($destinataire, $sujet, $contenu, $headers)) {
            $messageGlobal = 'Message envoyé avec succès.';
        } else {
            $messageGlobal = 'Mail non envoyé (normal sur MAMP local).';
        }

    } else {

        $messageGlobal = 'Le formulaire contient des erreurs.';

        $anciennesValeurs = [
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'message' => $message
        ];
    }
}