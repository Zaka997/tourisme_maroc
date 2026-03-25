<?php
session_start();
require_once '../php/ConnexionBDD.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant = trim($_POST['identifiant'] ?? '');
    $password    = $_POST['password'] ?? '';

    if (!$identifiant || !$password) {
        header("Location: ../page/admin_connexion.php?error=champs_manquants");
        exit();
    }

    $pdo  = Connexion::getConnexion();
    $stmt = $pdo->prepare("SELECT * FROM admin WHERE identifiant = ?");
    $stmt->execute([$identifiant]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($password, $admin['mot_de_passe'])) {
        $_SESSION['admin_id']  = $admin['id_admin'];
        $_SESSION['admin_nom'] = $admin['prenom'] . ' ' . $admin['nom'];
        $_SESSION['role']      = 'admin';
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../page/admin_connexion.php?error=identifiants_incorrects");
    }
    exit();
}
?>
