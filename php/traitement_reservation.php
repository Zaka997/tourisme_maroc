<?php
session_start();
require_once '../php/ConnexionBDD.php';

if (!isset($_SESSION['client_id'])) {
    header("Location: ../page/form_connexion.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_destination = (int)($_POST['id_destination'] ?? 0);
    $date_depart    = $_POST['date_depart'] ?? '';
    $date_retour    = $_POST['date_retour'] ?? '';
    $nb_personnes   = (int)($_POST['nb_personnes'] ?? 1);
    $id_client      = $_SESSION['client_id'];

    if (!$id_destination || !$date_depart || !$date_retour || $nb_personnes < 1) {
        header("Location: ../page/reservation.php?id=$id_destination&error=champs_manquants");
        exit();
    }

    if ($date_retour <= $date_depart) {
        header("Location: ../page/reservation.php?id=$id_destination&error=dates_invalides");
        exit();
    }

    $pdo = Connexion::getConnexion();

    // Vérifier nb_personnes_max et places restantes
    $dest = $pdo->prepare("SELECT nb_personnes_max, prix_base FROM destination WHERE id_destination = ?");
    $dest->execute([$id_destination]);
    $destination = $dest->fetch(PDO::FETCH_ASSOC);

    if (!$destination) {
        header("Location: ../index.php?error=destination_introuvable");
        exit();
    }

    // Compter les personnes déjà réservées sur ces dates
    $check = $pdo->prepare("
        SELECT COALESCE(SUM(nb_personnes), 0) AS total
        FROM reservation
        WHERE id_destination = ?
        AND statut != 'annulee'
        AND (date_depart <= ? AND date_retour >= ?)
    ");
    $check->execute([$id_destination, $date_retour, $date_depart]);
    $total_reserve = $check->fetchColumn();

    if (($total_reserve + $nb_personnes) > $destination['nb_personnes_max']) {
        $restantes = $destination['nb_personnes_max'] - $total_reserve;
        header("Location: ../page/reservation.php?id=$id_destination&error=complet&restantes=$restantes");
        exit();
    }

    // Calcul prix total
    $d1 = new DateTime($date_depart);
    $d2 = new DateTime($date_retour);
    $nb_jours   = $d1->diff($d2)->days;
    $prix_total = $destination['prix_base'] * $nb_personnes * $nb_jours;

    // Insérer la réservation
    $stmt = $pdo->prepare("
        INSERT INTO reservation (id_client, id_destination, date_depart, date_retour, nb_personnes, prix_total)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$id_client, $id_destination, $date_depart, $date_retour, $nb_personnes, $prix_total]);

    header("Location: ../page/mes_reservations.php?success=reservation_ok");
    exit();
}
?>
