<?php
require_once '../php/ConnexionBDD.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom      = trim($_POST['nom'] ?? '');
    $prenom   = trim($_POST['prenom'] ?? '');
    $mail     = trim($_POST['mail'] ?? '');
    $tel      = trim($_POST['tel'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$nom || !$prenom || !$mail || !$password) {
        header("Location: ../page/form_inscription.php?error=champs_manquants");
        exit();
    }

    $pdo = Connexion::getConnexion();

    // Vérifier si l'email existe déjà
    $check = $pdo->prepare("SELECT id_client FROM client WHERE mail = ?");
    $check->execute([$mail]);
    if ($check->fetch()) {
        header("Location: ../page/form_inscription.php?error=email_existe");
        exit();
    }

    $mot_de_passe = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO client (nom, prenom, mail, tel, mot_de_passe) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nom, $prenom, $mail, $tel, $mot_de_passe]);

    header("Location: ../page/form_connexion.php?success=inscription_ok");
    exit();
}
?>
