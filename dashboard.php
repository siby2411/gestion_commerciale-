<?php
session_start();
if (!isset($_SESSION['id_vendeur'])) { header("Location: login.php"); exit(); }
include_once 'db_connect.php';
$conn = db_connect();

$stats = [
    'nb_clients' => $conn->query("SELECT COUNT(*) FROM clients")->fetch_row()[0] ?? 0,
    'nb_produits' => $conn->query("SELECT COUNT(*) FROM produits")->fetch_row()[0] ?? 0,
    'total_ventes' => $conn->query("SELECT SUM(total) FROM factures")->fetch_row()[0] ?? 0
];
$nb_ruptures = $conn->query("SELECT COUNT(*) FROM produits WHERE stock_actuel <= seuil_alerte")->fetch_row()[0];

include 'header.php';
?>

<div class="row mt-3">
    <div class="col-md-12">
        <?php if ($nb_ruptures > 0): ?>
            <div class="alert alert-danger shadow-sm"><strong>Attention !</strong> Il y a <?= $nb_ruptures ?> produit(s) en alerte. <a href="stock_dashboard.php">Voir le détail</a></div>
        <?php endif; ?>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card p-3 bg-primary text-white"><h6>Total Ventes</h6><h3><?= number_format($stats['total_ventes'], 0, ',', ' ') ?> FCFA</h3></div></div>
    <div class="col-md-4"><div class="card p-3 bg-success text-white"><h6>Clients</h6><h3><?= $stats['nb_clients'] ?></h3></div></div>
    <div class="col-md-4"><div class="card p-3 bg-warning"><h6>Produits</h6><h3><?= $stats['nb_produits'] ?></h3></div></div>
</div>

<div class="card p-4 shadow-sm">
    <h5>Évolution CA (Derniers jours)</h5>
    <canvas id="salesChart" height="80"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
fetch('get_stats.php')
    .then(r => r.json())
    .then(data => {
        new Chart(document.getElementById('salesChart'), {
            type: 'line',
            data: { 
                labels: data.map(i => i.date), 
                datasets: [{ label: 'CA', data: data.map(i => i.ca), borderColor: '#0d6efd', tension: 0.1 }] 
            }
        });
    });
</script>
<?php include 'footer.php'; ?>
