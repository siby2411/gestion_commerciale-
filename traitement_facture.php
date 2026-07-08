<?php
session_start();
include_once 'db_connect.php';
$conn = db_connect();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'creer_facture') {
    $stmt = $conn->prepare("INSERT INTO factures (id_client, id_vendeur, total, type_document) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iids", $_POST['id_client'], $_SESSION['id_vendeur'], $_POST['total_facture_final'], $_POST['type_document']);
    $stmt->execute();
    $id_facture = $conn->insert_id;

    foreach ($_POST['produits'] as $p) {
        $conn->query("INSERT INTO lignes_facture (id_facture, id_produit, quantite, prix_unitaire) VALUES ($id_facture, {$p['id_produit']}, {$p['quantite']}, {$p['prix_unitaire']})");
        $conn->query("UPDATE produits SET stock_actuel = stock_actuel - {$p['quantite']} WHERE id_produit = {$p['id_produit']}");
    }
    header("Location: facturation.php?success=1");
    exit();
}
die("Erreur de traitement.");
?>
