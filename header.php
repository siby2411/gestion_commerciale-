<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Commerciale - Omega</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">Omega GesCom</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="crud_clients.php">Clients</a></li>
                <li class="nav-item"><a class="nav-link" href="stock_dashboard.php">Stock</a></li>
                <li class="nav-item"><a class="nav-link" href="facturation.php">Facturation</a></li>
                <li class="nav-item"><a class="nav-link" href="rapports_ventes.php">Rapports</a></li>
                <?php if (isset($_SESSION['id_vendeur'])): ?>
                <li class="nav-item"><button class="nav-link btn btn-link" data-bs-toggle="modal" data-bs-target="#approModal">+ Appro</button></li>
                <?php endif; ?>
                <li class="nav-item"><a class="nav-link btn btn-danger text-white ms-lg-3" href="logout.php">Déconnexion</a></li>
            </ul>
        </div>
    </div>
</nav>
