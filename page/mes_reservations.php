<?php
session_start();
if (!isset($_SESSION['client_id'])) {
    header("Location: form_connexion.php");
    exit();
}
require_once '../php/ConnexionBDD.php';
$pdo = Connexion::getConnexion();

$stmt = $pdo->prepare("
    SELECT r.*, d.nom AS nom_destination, d.photo
    FROM reservation r
    JOIN destination d ON r.id_destination = d.id_destination
    WHERE r.id_client = ?
    ORDER BY r.date_reservation DESC
");
$stmt->execute([$_SESSION['client_id']]);
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes réservations - Tourisme Maroc</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand fw-bold" href="../index.php">🇲🇦 Tourisme Maroc</a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="../index.php">Accueil</a></li>
            <li class="nav-item"><a class="nav-link" href="../php/deco.php">Déconnexion (<?php echo $_SESSION['client_nom']; ?>)</a></li>
        </ul>
    </div>
</nav>

<div class="container my-5">
    <h2 class="fw-bold mb-4">Mes réservations</h2>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Réservation effectuée avec succès !</div>
    <?php endif; ?>

    <?php if (empty($reservations)): ?>
        <div class="alert alert-info">Vous n'avez pas encore de réservations. <a href="../index.php">Découvrir les destinations</a></div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($reservations as $r): ?>
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($r['nom_destination']); ?></h5>
                        <p class="text-muted">Du <strong><?php echo $r['date_depart']; ?></strong> au <strong><?php echo $r['date_retour']; ?></strong></p>
                        <p class="text-muted">Personnes : <strong><?php echo $r['nb_personnes']; ?></strong></p>
                        <p class="text-muted">Prix total : <strong class="text-success"><?php echo $r['prix_total']; ?> €</strong></p>
                        <span class="badge <?php echo $r['statut'] === 'confirmee' ? 'bg-success' : ($r['statut'] === 'annulee' ? 'bg-danger' : 'bg-warning text-dark'); ?>">
                            <?php echo ucfirst($r['statut']); ?>
                        </span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<footer class="bg-dark text-white text-center py-3">
    <p class="mb-0">&copy; 2026 Tourisme Maroc.</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
