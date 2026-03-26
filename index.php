<?php
session_start();
require_once 'php/ConnexionBDD.php';
$pdo = Connexion::getConnexion();
$destinations = $pdo->query("SELECT * FROM destination")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tourisme Maroc</title>
    <link rel="shortcut icon" href="images/logo.jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">🇲🇦 Tourisme Maroc</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <?php if (isset($_SESSION['client_id'])): ?>
                    <li class="nav-item"><a class="nav-link" href="page/mes_reservations.php">Mes réservations</a></li>
                    <li class="nav-item"><a class="nav-link" href="php/deco.php">Déconnexion (<?php echo $_SESSION['client_nom']; ?>)</a></li>
                <?php elseif (isset($_SESSION['admin_id'])): ?>
                    <li class="nav-item"><a class="nav-link" href="admin/dashboard.php">Admin</a></li>
                    <li class="nav-item"><a class="nav-link" href="php/deco.php">Déconnexion</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="page/form_connexion.php">Connexion</a></li>
                    <li class="nav-item"><a class="nav-link" href="page/form_inscription.php">Inscription</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero -->
<div class="hero text-white text-center d-flex align-items-center justify-content-center">
    <div>
        <h1 class="display-4 fw-bold">Découvrez le Maroc</h1>
        <p class="lead">Des destinations exceptionnelles vous attendent</p>
    </div>
</div>

<!-- Destinations -->
<div class="container my-5">
    <h2 class="text-center mb-4">Nos Destinations</h2>
    <div class="row">
        <?php foreach ($destinations as $dest): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="<?php echo htmlspecialchars($dest['photo']); ?>"
                     class="card-img-top dest-img"
                     alt="<?php echo htmlspecialchars($dest['nom']); ?>"
                     onerror="this.src='images/default.jpg'">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($dest['nom']); ?></h5>
                    <p class="card-text text-muted"><?php echo htmlspecialchars(substr($dest['description'], 0, 80)) . '...'; ?></p>
                    <p class="fw-bold text-success">À partir de <?php echo $dest['prix_base']; ?> €/pers/nuit</p>
                    <p class="text-muted small">Max <?php echo $dest['nb_personnes_max']; ?> personnes</p>
                </div>
                <div class="card-footer bg-white">
                    <a href="page/destination.php?id=<?php echo $dest['id_destination']; ?>" class="btn btn-outline-success w-100">Voir plus</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<footer class="bg-dark text-white text-center py-3">
    <p class="mb-0">&copy; 2026 Tourisme Maroc. Tous droits réservés.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
