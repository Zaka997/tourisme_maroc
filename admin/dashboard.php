<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../page/admin_connexion.php");
    exit();
}
require_once '../php/ConnexionBDD.php';
$pdo = Connexion::getConnexion();

$nb_destinations  = $pdo->query("SELECT COUNT(*) FROM destination")->fetchColumn();
$nb_reservations  = $pdo->query("SELECT COUNT(*) FROM reservation")->fetchColumn();
$nb_clients       = $pdo->query("SELECT COUNT(*) FROM client")->fetchColumn();
$nb_attente       = $pdo->query("SELECT COUNT(*) FROM reservation WHERE statut = 'en_attente'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Tourisme Maroc</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">Admin - Tourisme Maroc</a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="destinations.php">Destinations</a></li>
            <li class="nav-item"><a class="nav-link" href="activites.php">Activités</a></li>
            <li class="nav-item"><a class="nav-link" href="reservations.php">Réservations</a></li>
            <li class="nav-item"><a class="nav-link" href="../php/deco.php">Déconnexion</a></li>
        </ul>
    </div>
</nav>

<div class="container my-5">
    <h2 class="fw-bold mb-4">Tableau de bord</h2>
    <p class="text-muted">Bienvenue, <?php echo $_SESSION['admin_nom']; ?></p>

    <div class="row">
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-success text-center p-3">
                <h3><?php echo $nb_destinations; ?></h3>
                <p class="mb-0">Destinations</p>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-primary text-center p-3">
                <h3><?php echo $nb_reservations; ?></h3>
                <p class="mb-0">Réservations</p>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-info text-center p-3">
                <h3><?php echo $nb_clients; ?></h3>
                <p class="mb-0">Clients</p>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-warning text-center p-3">
                <h3><?php echo $nb_attente; ?></h3>
                <p class="mb-0">En attente</p>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-4">
            <a href="destinations.php" class="btn btn-outline-success w-100 py-3 mb-3">Gérer les destinations</a>
        </div>
        <div class="col-md-4">
            <a href="activites.php" class="btn btn-outline-primary w-100 py-3 mb-3">Gérer les activités</a>
        </div>
        <div class="col-md-4">
            <a href="reservations.php" class="btn btn-outline-warning w-100 py-3 mb-3">Gérer les réservations</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
