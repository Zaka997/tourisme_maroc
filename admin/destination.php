<?php
session_start();
require_once '../php/ConnexionBDD.php';
$pdo = Connexion::getConnexion();

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header("Location: ../index.php"); exit(); }

$stmt = $pdo->prepare("SELECT * FROM destination WHERE id_destination = ?");
$stmt->execute([$id]);
$dest = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$dest) { header("Location: ../index.php"); exit(); }

$activites = $pdo->prepare("SELECT * FROM activite WHERE id_destination = ?");
$activites->execute([$id]);
$activites = $activites->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($dest['nom']); ?> - Tourisme Maroc</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand fw-bold" href="../index.php">🇲🇦 Tourisme Maroc</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <?php if (isset($_SESSION['client_id'])): ?>
                    <li class="nav-item"><a class="nav-link" href="mes_reservations.php">Mes réservations</a></li>
                    <li class="nav-item"><a class="nav-link" href="../php/deco.php">Déconnexion</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="form_connexion.php">Connexion</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container my-5">
    <a href="../index.php" class="btn btn-outline-secondary mb-3">&larr; Retour</a>

    <div class="row">
        <div class="col-md-6">
            <img src="../<?php echo htmlspecialchars($dest['photo']); ?>"
                 class="img-fluid rounded shadow"
                 alt="<?php echo htmlspecialchars($dest['nom']); ?>"
                 onerror="this.src='../images/default.jpg'">
        </div>
        <div class="col-md-6">
            <h1 class="fw-bold"><?php echo htmlspecialchars($dest['nom']); ?></h1>
            <p class="text-muted"><?php echo htmlspecialchars($dest['description']); ?></p>
            <p class="fs-5 text-success fw-bold"><?php echo $dest['prix_base']; ?> €/personne/nuit</p>
            <p class="text-muted">Maximum : <strong><?php echo $dest['nb_personnes_max']; ?> personnes</strong></p>
            <?php if (isset($_SESSION['client_id'])): ?>
                <a href="reservation.php?id=<?php echo $dest['id_destination']; ?>" class="btn btn-success btn-lg w-100 mt-3">Réserver</a>
            <?php else: ?>
                <a href="form_connexion.php" class="btn btn-outline-success btn-lg w-100 mt-3">Connectez-vous pour réserver</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Activités -->
    <?php if (!empty($activites)): ?>
    <h3 class="mt-5 mb-3">Activités disponibles</h3>
    <div class="row">
        <?php foreach ($activites as $act): ?>
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($act['nom']); ?></h5>
                    <p class="card-text text-muted"><?php echo htmlspecialchars($act['description']); ?></p>
                    <p class="fw-bold text-success"><?php echo $act['prix'] > 0 ? $act['prix'] . ' €' : 'Gratuit'; ?></p>
                    <?php if ($act['duree_heures']): ?>
                        <p class="text-muted small">Durée : <?php echo $act['duree_heures']; ?>h</p>
                    <?php endif; ?>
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
