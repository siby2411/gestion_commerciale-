<?php
session_start();
include_once 'db_connect.php';
$conn = db_connect();
if (!isset($_SESSION['id_vendeur'])) { header("Location: login.php"); exit(); }

$clients = $conn->query("SELECT id_client, nom FROM clients ORDER BY nom ASC")->fetch_all(MYSQLI_ASSOC);
$produits = $conn->query("SELECT id_produit, code_produit, designation, prix_unitaire FROM produits")->fetch_all(MYSQLI_ASSOC);
$product_options = '<option value="">Choisir un produit</option>';
foreach ($produits as $p) {
    $product_options .= "<option value=\"{$p['id_produit']}\" data-prix=\"{$p['prix_unitaire']}\">{$p['designation']} ({$p['prix_unitaire']} FCFA)</option>";
}
include 'header.php';
?>

<div class="container mt-5">
    <div class="card shadow-lg mx-auto" style="max-width: 900px;">
        <div class="card-header bg-primary text-white text-center">
            <h3 class="mb-0">OMEGA INFORMATIQUE CONSULTING</h3>
            <small>Gestion Commerciale - Module de Facturation</small>
        </div>
        <div class="card-body p-4">
            <form action="traitement_facture.php" method="post">
                <input type="hidden" name="action" value="creer_facture">
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Client</label>
                        <select name="id_client" class="form-select" required>
                            <?php foreach ($clients as $c) echo "<option value='{$c['id_client']}'>{$c['nom']}</option>"; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Type de document</label>
                        <select name="type_document" class="form-select">
                            <option value="FACTURE">FACTURE</option>
                            <option value="BL">BON DE LIVRAISON</option>
                            <option value="BC">BON DE COMMANDE</option>
                        </select>
                    </div>
                </div>

                <table class="table table-bordered" id="productTable">
                    <thead class="table-light"><tr><th>Produit</th><th>Qté</th><th>Prix</th><th>Total</th><th>-</th></tr></thead>
                    <tbody></tbody>
                </table>
                <button type="button" class="btn btn-sm btn-secondary" onclick="ajouterLigne()">+ Ajouter Produit</button>
                
                <div class="text-end mt-4">
                    <h4>TOTAL GLOBAL: <span id="total_global">0.00</span> FCFA</h4>
                    <input type="hidden" name="total_facture_final" id="total_facture_final" value="0">
                    <button type="submit" class="btn btn-success btn-lg">Enregistrer le document</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    let rowCount = 0;
    const PRODUCT_OPTIONS = `<?php echo $product_options; ?>`;

    function ajouterLigne() {
        rowCount++;
        const tbody = document.querySelector('#productTable tbody');
        const row = tbody.insertRow();
        row.innerHTML = `
            <td><select name="produits[${rowCount}][id_produit]" class="form-select" onchange="updateRow(${rowCount})">${PRODUCT_OPTIONS}</select></td>
            <td><input type="number" name="produits[${rowCount}][quantite]" class="form-control" value="1" oninput="updateRow(${rowCount})"></td>
            <td><input type="text" name="produits[${rowCount}][prix_unitaire]" class="form-control" readonly></td>
            <td><span id="subtotal_${rowCount}">0.00</span></td>
            <td><button type="button" class="btn btn-danger btn-sm" onclick="this.parentElement.parentElement.remove(); updateTotalGlobal();">X</button></td>
        `;
    }

    function updateRow(id) {
        const row = document.getElementById(`row_${id}`) || document.querySelectorAll('tbody tr')[id-1];
        const sel = row.querySelector('select');
        const prix = sel.options[sel.selectedIndex].dataset.prix || 0;
        const qte = row.querySelector('input[type="number"]').value;
        row.querySelector('input[name*="prix_unitaire"]').value = prix;
        row.querySelector(`span[id^="subtotal_"]`).textContent = (prix * qte).toFixed(2);
        updateTotalGlobal();
    }

    function updateTotalGlobal() {
        let total = 0;
        document.querySelectorAll('span[id^="subtotal_"]').forEach(s => total += parseFloat(s.textContent));
        document.getElementById('total_global').textContent = total.toFixed(2);
        document.getElementById('total_facture_final').value = total.toFixed(2);
    }
</script>
<?php include 'footer.php'; ?>
