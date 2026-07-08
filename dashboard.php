<?php
session_start();
if (!isset($_SESSION['id_vendeur'])) { header("Location: login.php"); exit(); }
include_once 'db_connect.php';
$conn = db_connect();

// Gestion des filtres de date
$date_debut = $_GET['date_debut'] ?? date('Y-m-01');
$date_fin = $_GET['date_fin'] ?? date('Y-m-d');

// Statistiques de base
$stats = [
    'nb_clients' => $conn->query("SELECT COUNT(*) FROM clients")->fetch_row()[0] ?? 0,
    'nb_produits' => $conn->query("SELECT COUNT(*) FROM produits")->fetch_row()[0] ?? 0,
    'total_ventes' => $conn->query("SELECT SUM(total) FROM factures WHERE date_facture BETWEEN '$date_debut 00:00:00' AND '$date_fin 23:59:59'")->fetch_row()[0] ?? 0
];

include 'header.php';
?>

<div class="container mt-4">
    <div class="p-4 mb-4 bg-light rounded-3 shadow-sm">
        <h1 class="display-5 fw-bold">Tableau de Bord - Omega Informatique</h1>
    </div>

    <form method="get" class="row g-3 mb-4 align-items-end">
        <div class="col-md-4">
            <label>Date début</label>
            <input type="date" name="date_debut" class="form-control" value="<?= $date_debut ?>">
        </div>
        <div class="col-md-4">
            <label>Date fin</label>
            <input type="date" name="date_fin" class="form-control" value="<?= $date_fin ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Filtrer</button>
        </div>
    </form>

    <div class="row g-3 mb-5">
        <div class="col-md-4"><div class="card p-3 bg-primary text-white"><h6>CA Période</h6><h3><?= number_format($stats['total_ventes'], 0, ',', ' ') ?> FCFA</h3></div></div>
        <div class="col-md-4"><div class="card p-3 bg-success text-white"><h6>Total Clients</h6><h3><?= $stats['nb_clients'] ?></h3></div></div>
        <div class="col-md-4"><div class="card p-3 bg-warning"><h6>Total Produits</h6><h3><?= $stats['nb_produits'] ?></h3></div></div>
    </div>

    <div class="row mt-5">
        <div class="col-md-8">
            <div class="card p-4 shadow-sm"><h5>Évolution CA (Période)</h5><canvas id="salesChart" height="100"></canvas></div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 shadow-sm"><h5>Répartition Documents</h5><canvas id="docsChart"></canvas></div>
        </div>
    </div>

    <div class="mt-5 card p-4 shadow-sm">
        <h5>États Financiers par Type</h5>
        <table class="table table-striped">
            <thead><tr><th>Type</th><th>Volume</th><th>Total</th></tr></thead>
            <tbody>
                <?php 
                $res = $conn->query("SELECT type_document, COUNT(*) as nb, SUM(total) as montant FROM factures WHERE date_facture BETWEEN '$date_debut 00:00:00' AND '$date_fin 23:59:59' GROUP BY type_document");
                while($row = $res->fetch_assoc()): ?>
                <tr><td><?= $row['type_document'] ?></td><td><?= $row['nb'] ?></td><td><?= number_format($row['montant'], 0, ',', ' ') ?> FCFA</td></tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Le fetch pointe vers le fichier JSON des stats
fetch('get_stats.php?d1=<?= $date_debut ?>&d2=<?= $date_fin ?>')
    .then(r => r.json())
    .then(data => {
        new Chart(document.getElementById('salesChart'), {
            type: 'line',
            data: { labels: data.map(i => i.date), datasets: [{ label: 'CA', data: data.map(i => i.ca), borderColor: '#0d6efd' }] }
        });
    });
</script>
<?php include 'footer.php'; ?>
