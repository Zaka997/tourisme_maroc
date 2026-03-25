<?php
session_start();
require_once '../php/ConnexionBDD.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mail     = trim($_POST['mail'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$mail || !$password) {
        header("Location: ../page/form_connexion.php?error=champs_manquants");
        exit();
    }

    $pdo  = Connexion::getConnexion();
    $stmt = $pdo->prepare("SELECT * FROM client WHERE mail = ?");
    $stmt->execute([$mail]);
    $client = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($client && password_verify($password, $client['mot_de_passe'])) {
        $_SESSION['client_id']  = $client['id_client'];
        $_SESSION['client_nom'] = $client['prenom'] . ' ' . $client['nom'];
        $_SESSION['role']       = 'client';
        header("Location: ../index.php");
    } else {
        header("Location: ../page/form_connexion.php?error=identifiants_incorrects");
    }
    exit();
}
?>
