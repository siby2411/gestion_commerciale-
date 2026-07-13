<?php
session_start();
if (!isset($_SESSION['id_vendeur'])) exit("Accès refusé");
include_once 'db_connect.php';
$conn = db_connect();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_produit = (int)$_POST['id_produit'];
    $quantite = (int)$_POST['quantite'];
    $id_vendeur = $_SESSION['id_vendeur'];

    $stmt = $conn->prepare("INSERT INTO approvisionnements (id_produit, quantite, date_appro, id_vendeur) VALUES (?, ?, NOW(), ?)");
    $stmt->bind_param("iii", $id_produit, $quantite, $id_vendeur);
    
    if ($stmt->execute()) {
        header("Location: dashboard.php?msg=success");
    } else {
        echo "Erreur lors de l'enregistrement.";
    }
}
?>
