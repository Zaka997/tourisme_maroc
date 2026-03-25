<?php
session_start();
if (!isset($_SESSION['client_id'])) {
    header("Location: form_connexion.php");
    exit();
}
require_once '../php/ConnexionBDD.php';
$pdo = Connexion::getConnexion();

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header("Location: ../index.php"); exit(); }

$stmt = $pdo->prepare("SELECT * FROM destination WHERE id_destination = ?");
$stmt->execute([$id]);
$dest = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$dest) { header("Location: ../index.php"); exit(); }

$error = $_GET['error'] ?? '';
$restantes = $_GET['restantes'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réserver - <?php echo htmlspecialchars($dest['nom']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand fw-bold" href="../index.php">🇲🇦 Tourisme Maroc</a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="../php/deco.php">Déconnexion</a></li>
        </ul>
    </div>
</nav>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2 class="fw-bold mb-4">Réserver - <?php echo htmlspecialchars($dest['nom']); ?></h2>

            <?php if ($error === 'complet'): ?>
                <div class="alert alert-danger">Places insuffisantes. Il reste <?php echo $restantes; ?> place(s) disponible(s).</div>
            <?php elseif ($error === 'dates_invalides'): ?>
                <div class="alert alert-danger">La date de retour doit être après la date de départ.</div>
            <?php elseif ($error === 'champs_manquants'): ?>
                <div class="alert alert-danger">Veuillez remplir tous les champs.</div>
            <?php endif; ?>

            <div class="card shadow-sm p-4">
                <p class="text-muted">Prix : <strong class="text-success"><?php echo $dest['prix_base']; ?> €/pers/nuit</strong></p>
                <p class="text-muted">Places max : <strong><?php echo $dest['nb_personnes_max']; ?></strong></p>

                <form action="../php/traitement_reservation.php" method="post">
                    <input type="hidden" name="id_destination" value="<?php echo $dest['id_destination']; ?>">

                    <div class="mb-3">
                        <label class="form-label fw-bold">Date de départ</label>
                        <input type="date" name="date_depart" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Date de retour</label>
                        <input type="date" name="date_retour" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nombre de personnes</label>
                        <input type="number" name="nb_personnes" class="form-control" min="1" max="<?php echo $dest['nb_personnes_max']; ?>" value="1" required>
                    </div>

                    <button type="submit" class="btn btn-success w-100">Confirmer la réservation</button>
                </form>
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
