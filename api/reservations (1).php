<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../page/admin_connexion.php");
    exit();
}
require_once '../php/ConnexionBDD.php';
$pdo = Connexion::getConnexion();

// Changer statut
if (isset($_GET['statut']) && isset($_GET['id'])) {
    $statut = $_GET['statut'];
    $id     = (int)$_GET['id'];
    if (in_array($statut, ['confirmee', 'annulee', 'en_attente'])) {
        $pdo->prepare("UPDATE reservation SET statut = ? WHERE id_reservation = ?")->execute([$statut, $id]);
    }
    header("Location: reservations.php?success=1");
    exit();
}

$reservations = $pdo->query("
    SELECT r.*, 
           c.nom AS nom_client, c.prenom AS prenom_client, c.mail,
           d.nom AS nom_destination
    FROM reservation r
    JOIN client c ON r.id_client = c.id_client
    JOIN destination d ON r.id_destination = d.id_destination
    ORDER BY r.date_reservation DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservations - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">Admin - Tourisme Maroc</a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="destinations.php">Destinations</a></li>
            <li class="nav-item"><a class="nav-link" href="activites.php">Activités</a></li>
            <li class="nav-item"><a class="nav-link" href="../php/deco.php">Déconnexion</a></li>
        </ul>
    </div>
</nav>

<div class="container my-5">
    <h2 class="fw-bold mb-4">Gestion des réservations</h2>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Statut mis à jour !</div>
    <?php endif; ?>

    <table class="table table-hover shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Client</th>
                <th>Destination</th>
                <th>Départ</th>
                <th>Retour</th>
                <th>Personnes</th>
                <th>Prix total</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reservations as $r): ?>
            <tr>
                <td><?php echo htmlspecialchars($r['prenom_client'] . ' ' . $r['nom_client']); ?><br><small class="text-muted"><?php echo $r['mail']; ?></small></td>
                <td><?php echo htmlspecialchars($r['nom_destination']); ?></td>
                <td><?php echo $r['date_depart']; ?></td>
                <td><?php echo $r['date_retour']; ?></td>
                <td><?php echo $r['nb_personnes']; ?></td>
                <td><?php echo $r['prix_total']; ?> €</td>
                <td>
                    <span class="badge <?php echo $r['statut'] === 'confirmee' ? 'bg-success' : ($r['statut'] === 'annulee' ? 'bg-danger' : 'bg-warning text-dark'); ?>">
                        <?php echo ucfirst($r['statut']); ?>
                    </span>
                </td>
                <td>
                    <?php if ($r['statut'] !== 'confirmee'): ?>
                        <a href="reservations.php?id=<?php echo $r['id_reservation']; ?>&statut=confirmee" class="btn btn-sm btn-success">Confirmer</a>
                    <?php endif; ?>
                    <?php if ($r['statut'] !== 'annulee'): ?>
                        <a href="reservations.php?id=<?php echo $r['id_reservation']; ?>&statut=annulee" class="btn btn-sm btn-danger" onclick="return confirm('Annuler cette réservation ?')">Annuler</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
