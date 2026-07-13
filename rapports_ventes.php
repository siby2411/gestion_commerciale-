<?php
// Fichier : rapports_ventes.php
session_start();
include_once 'db_connect.php';

if (!isset($_SESSION['id_vendeur'])) {
    header("Location: login.php");
    exit();
}

$conn = db_connect();

// Dates par défaut pour juillet 2026
$date_debut = $_GET['date_debut'] ?? '2026-07-01';
$date_fin = $_GET['date_fin'] ?? '2026-07-31';
$id_vendeur_filtre = intval($_GET['id_vendeur'] ?? 0);

if (!isset($_SESSION['est_admin']) || !$_SESSION['est_admin']) {
    $id_vendeur_filtre = $_SESSION['id_vendeur'];
}

// 1. Performance des Vendeurs
$sql_perf = "SELECT v.nom AS nom_vendeur, COUNT(f.id_facture) AS nombre_documents, 
             SUM(CASE WHEN f.type_document IN ('FACTURE', 'BL') THEN f.total ELSE 0 END) AS chiffre_affaires_reels
             FROM vendeurs v
             JOIN factures f ON v.id_vendeur = f.id_vendeur
             WHERE f.type_document != 'BC' AND f.date_facture BETWEEN ? AND DATE_ADD(?, INTERVAL 1 DAY)
             " . ($id_vendeur_filtre > 0 ? " AND v.id_vendeur = ?" : "") . "
             GROUP BY v.id_vendeur, v.nom ORDER BY chiffre_affaires_reels DESC";

$params_perf = [$date_debut, $date_fin]; $types_perf = "ss";
if ($id_vendeur_filtre > 0) { $params_perf[] = $id_vendeur_filtre; $types_perf .= "i"; }
$stmt_perf = $conn->prepare($sql_perf); $stmt_perf->bind_param($types_perf, ...$params_perf);
$stmt_perf->execute();
$ventes_vendeur = $stmt_perf->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt_perf->close();

// 2. Top 10 Produits
$sql_top = "SELECT p.code_produit, p.designation, SUM(lf.quantite) AS total_quantite_vendue, 
            SUM(lf.quantite * lf.prix_unitaire) AS total_montant_produit
            FROM produits p
            JOIN lignes_facture lf ON p.id_produit = lf.id_produit
            JOIN factures f ON lf.id_facture = f.id_facture
            WHERE f.type_document IN ('FACTURE', 'BL') AND f.date_facture BETWEEN ? AND DATE_ADD(?, INTERVAL 1 DAY)
            GROUP BY p.id_produit, p.code_produit, p.designation ORDER BY total_quantite_vendue DESC LIMIT 10";

$stmt_top = $conn->prepare($sql_top); $stmt_top->bind_param("ss", $date_debut, $date_fin);
$stmt_top->execute();
$top_produits = $stmt_top->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt_top->close();
$conn->close();

include 'header.php';
?>

<style>
    @media print {
        .no-print { display: none !important; }
        body { font-family: Arial, sans-serif; }
        .card, .table { border: 1px solid #000 !important; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px; }
        .table-dark { background-color: #333 !important; color: white !important; }
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>📊 Rapports de Ventes</h1>
    <button onclick="window.print()" class="btn btn-danger no-print">
        <i class="bi bi-printer"></i> Imprimer / Enregistrer en PDF
    </button>
</div>

<div class="card shadow p-3 mb-4 no-print">
    <form method="get" action="rapports_ventes.php" class="row g-3 align-items-end">
        <div class="col-md-3"><label>Début:</label><input type="date" name="date_debut" class="form-control" value="<?= $date_debut ?>" required></div>
        <div class="col-md-3"><label>Fin:</label><input type="date" name="date_fin" class="form-control" value="<?= $date_fin ?>" required></div>
        <div class="col-md-4"><button type="submit" class="btn btn-primary w-100">Appliquer Filtre</button></div>
    </form>
</div>

<h3>Performance Vendeurs</h3>
<table class="table table-striped shadow-sm">
    <thead class="table-dark"><tr><th>Vendeur</th><th>Docs</th><th>CA (DZD)</th></tr></thead>
    <tbody>
        <?php foreach ($ventes_vendeur as $v): ?>
        <tr><td><?= htmlspecialchars($v['nom_vendeur']) ?></td><td><?= $v['nombre_documents'] ?></td>
        <td><?= number_format($v['chiffre_affaires_reels'], 2, ',', ' ') ?></td></tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h3>Top 10 Produits</h3>
<table class="table table-bordered shadow-sm">
    <thead class="table-primary"><tr><th>Code</th><th>Produit</th><th>Qté</th><th>Montant</th></tr></thead>
    <tbody>
        <?php foreach ($top_produits as $p): ?>
        <tr><td><?= $p['code_produit'] ?></td><td><?= $p['designation'] ?></td>
        <td><?= $p['total_quantite_vendue'] ?></td><td><?= number_format($p['total_montant_produit'], 2, ',', ' ') ?></td></tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>
