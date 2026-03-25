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
    $id = (int)$_GET['supprimer'];
    $pdo->prepare("DELETE FROM destination WHERE id_destination = ?")->execute([$id]);
    header("Location: destinations.php?success=supprime");
    exit();
}

// Ajouter
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'ajouter') {
    $nom             = trim($_POST['nom']);
    $description     = trim($_POST['description']);
    $photo           = trim($_POST['photo']);
    $id_region       = (int)$_POST['id_region'];
    $nb_personnes_max = (int)$_POST['nb_personnes_max'];
    $prix_base       = (float)$_POST['prix_base'];

    $pdo->prepare("INSERT INTO destination (nom, description, photo, id_region, nb_personnes_max, prix_base) VALUES (?, ?, ?, ?, ?, ?)")
        ->execute([$nom, $description, $photo, $id_region, $nb_personnes_max, $prix_base]);

    header("Location: destinations.php?success=ajoute");
    exit();
}

// Modifier
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'modifier') {
    $id              = (int)$_POST['id_destination'];
    $nom             = trim($_POST['nom']);
    $description     = trim($_POST['description']);
    $photo           = trim($_POST['photo']);
    $nb_personnes_max = (int)$_POST['nb_personnes_max'];
    $prix_base       = (float)$_POST['prix_base'];

    $pdo->prepare("UPDATE destination SET nom=?, description=?, photo=?, nb_personnes_max=?, prix_base=? WHERE id_destination=?")
        ->execute([$nom, $description, $photo, $nb_personnes_max, $prix_base, $id]);

    header("Location: destinations.php?success=modifie");
    exit();
}

$destinations = $pdo->query("SELECT d.*, r.nom AS nom_region FROM destination d LEFT JOIN region r ON d.id_region = r.id_region")->fetchAll(PDO::FETCH_ASSOC);
$regions      = $pdo->query("SELECT * FROM region")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destinations - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">Admin - Tourisme Maroc</a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="activites.php">Activités</a></li>
            <li class="nav-item"><a class="nav-link" href="reservations.php">Réservations</a></li>
            <li class="nav-item"><a class="nav-link" href="../php/deco.php">Déconnexion</a></li>
        </ul>
    </div>
</nav>

<div class="container my-5">
    <h2 class="fw-bold mb-4">Gestion des destinations</h2>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Opération effectuée avec succès !</div>
    <?php endif; ?>

    <!-- Formulaire ajout -->
    <div class="card shadow-sm p-4 mb-5">
        <h5 class="fw-bold mb-3">Ajouter une destination</h5>
        <form action="destinations.php" method="post">
            <input type="hidden" name="action" value="ajouter">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Région</label>
                    <select name="id_region" class="form-select" required>
                        <?php foreach ($regions as $r): ?>
                            <option value="<?php echo $r['id_region']; ?>"><?php echo htmlspecialchars($r['nom']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="2"></textarea>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Photo (chemin)</label>
                    <input type="text" name="photo" class="form-control" placeholder="images/photo.jpg">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Prix base (€/pers/nuit)</label>
                    <input type="number" name="prix_base" class="form-control" step="0.01" min="0" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Nb personnes max</label>
                    <input type="number" name="nb_personnes_max" class="form-control" min="1" required>
                </div>
            </div>
            <button type="submit" class="btn btn-success">Ajouter</button>
        </form>
    </div>

    <!-- Liste destinations -->
    <table class="table table-hover shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Nom</th>
                <th>Région</th>
                <th>Prix base</th>
                <th>Max personnes</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($destinations as $d): ?>
            <tr>
                <td><?php echo htmlspecialchars($d['nom']); ?></td>
                <td><?php echo htmlspecialchars($d['nom_region']); ?></td>
                <td><?php echo $d['prix_base']; ?> €</td>
                <td><?php echo $d['nb_personnes_max']; ?></td>
                <td>
                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modal_<?php echo $d['id_destination']; ?>">Modifier</button>
                    <a href="destinations.php?supprimer=<?php echo $d['id_destination']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cette destination ?')">Supprimer</a>
                </td>
            </tr>

            <!-- Modal modifier -->
            <div class="modal fade" id="modal_<?php echo $d['id_destination']; ?>" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Modifier - <?php echo htmlspecialchars($d['nom']); ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <form action="destinations.php" method="post">
                                <input type="hidden" name="action" value="modifier">
                                <input type="hidden" name="id_destination" value="<?php echo $d['id_destination']; ?>">
                                <div class="mb-3">
                                    <label class="form-label">Nom</label>
                                    <input type="text" name="nom" class="form-control" value="<?php echo htmlspecialchars($d['nom']); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control"><?php echo htmlspecialchars($d['description']); ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Photo</label>
                                    <input type="text" name="photo" class="form-control" value="<?php echo htmlspecialchars($d['photo']); ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Prix base</label>
                                    <input type="number" name="prix_base" class="form-control" step="0.01" value="<?php echo $d['prix_base']; ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Nb personnes max</label>
                                    <input type="number" name="nb_personnes_max" class="form-control" value="<?php echo $d['nb_personnes_max']; ?>">
                                </div>
                                <button type="submit" class="btn btn-warning w-100">Modifier</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
