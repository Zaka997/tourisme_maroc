<?php
session_start();
if (isset($_SESSION['client_id'])) {
    header("Location: ../index.php");
    exit();
}
$error = $_GET['error'] ?? '';
$success = $_GET['success'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Tourisme Maroc</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand fw-bold" href="../index.php">🇲🇦 Tourisme Maroc</a>
    </div>
</nav>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm p-4">
                <h3 class="fw-bold mb-4 text-center">Connexion</h3>

                <?php if ($error === 'identifiants_incorrects'): ?>
                    <div class="alert alert-danger">Email ou mot de passe incorrect.</div>
                <?php elseif ($error === 'champs_manquants'): ?>
                    <div class="alert alert-danger">Veuillez remplir tous les champs.</div>
                <?php endif; ?>

                <?php if ($success === 'inscription_ok'): ?>
                    <div class="alert alert-success">Compte créé ! Vous pouvez vous connecter.</div>
                <?php endif; ?>

                <form action="../php/login.php" method="post">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="mail" class="form-control" placeholder="votre@email.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Mot de passe</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Se connecter</button>
                </form>
                <p class="text-center mt-3">Pas de compte ? <a href="form_inscription.php">S'inscrire</a></p>
            </div>
        </div>
    </div>
</div>

<footer class="bg-dark text-white text-center py-3">
    <p class="mb-0">&copy; 2026 Tourisme Maroc.</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
