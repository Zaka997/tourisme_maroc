<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../page/admin_connexion.php");
    exit();
}
require_once '../php/ConnexionBDD.php';
$pdo = Connexion::getConnexion();

// Supprimer
if (isset($_GET['supprimer'])) {
    $pdo->prepare("DELETE FROM activite WHERE id_activite = ?")->execute([(int)$_GET['supprimer']]);
    header("Location: activites.php?success=supprime");
    exit();
}

// Ajouter
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'ajouter') {
    $nom            = trim($_POST['nom']);
    $description    = trim($_POST['description']);
    $prix           = (float)$_POST['prix'];
    $duree          = $_POST['duree_heures'] !== '' ? (int)$_POST['duree_heures'] : null;
    $id_destination = (int)$_POST['id_destination'];

    $pdo->prepare("INSERT INTO activite (nom, description, prix, duree_heures, id_destination) VALUES (?, ?, ?, ?, ?)")
        ->execute([$nom, $description, $prix, $duree, $id_destination]);

    header("Location: activites.php?success=ajoute");
    exit();
}

$activites    = $pdo->query("SELECT a.*, d.nom AS nom_destination FROM activite a JOIN destination d ON a.id_destination = d.id_destination ORDER BY d.nom")->fetchAll(PDO::FETCH_ASSOC);
$destinations = $pdo->query("SELECT * FROM destination ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activités - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">Admin - Tourisme Maroc</a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="destinations.php">Destinations</a></li>
            <li class="nav-item"><a class="nav-link" href="reservations.php">Réservations</a></li>
            <li class="nav-item"><a class="nav-link" href="../php/deco.php">Déconnexion</a></li>
        </ul>
    </div>
</nav>

<div class="container my-5">
    <h2 class="fw-bold mb-4">Gestion des activités</h2>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Opération effectuée avec succès !</div>
    <?php endif; ?>

    <!-- Formulaire ajout -->
    <div class="card shadow-sm p-4 mb-5">
        <h5 class="fw-bold mb-3">Ajouter une activité</h5>
        <form action="activites.php" method="post">
            <input type="hidden" name="action" value="ajouter">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Destination</label>
                    <select name="id_destination" class="form-select" required>
                        <?php foreach ($destinations as $d): ?>
                            <option value="<?php echo $d['id_destination']; ?>"><?php echo htmlspecialchars($d['nom']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="2"></textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Prix (€)</label>
                    <input type="number" name="prix" class="form-control" step="0.01" min="0" value="0">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Durée (heures)</label>
                    <input type="number" name="duree_heures" class="form-control" min="1" placeholder="Laisser vide si illimité">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Ajouter</button>
        </form>
    </div>

    <!-- Liste activités -->
    <table class="table table-hover shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Nom</th>
                <th>Destination</th>
                <th>Prix</th>
                <th>Durée</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($activites as $a): ?>
            <tr>
                <td><?php echo htmlspecialchars($a['nom']); ?></td>
                <td><?php echo htmlspecialchars($a['nom_destination']); ?></td>
                <td><?php echo $a['prix'] > 0 ? $a['prix'] . ' €' : 'Gratuit'; ?></td>
                <td><?php echo $a['duree_heures'] ? $a['duree_heures'] . 'h' : '-'; ?></td>
                <td>
                    <a href="activites.php?supprimer=<?php echo $a['id_activite']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ?')">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
