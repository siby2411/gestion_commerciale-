<?php
session_start();
include_once 'db_connect.php';
$conn = db_connect();
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id_vendeur, nom, mot_de_passe FROM vendeurs WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();
    
    if ($v = $res->fetch_assoc()) {
        // Vérification par hachage SHA256 (universel et compatible)
        if (hash('sha256', $password) === $v['mot_de_passe']) {
            $_SESSION['id_vendeur'] = $v['id_vendeur'];
            $_SESSION['nom_vendeur'] = $v['nom'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Mot de passe incorrect.";
        }
    } else {
        $error = "Utilisateur introuvable.";
    }
}
include 'header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="text-center mb-4">Connexion Vendeur</h3>
                    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Vendeur</label>
                            <select name="email" class="form-select">
                                <?php 
                                $res = $conn->query("SELECT email, nom FROM vendeurs");
                                while($v = $res->fetch_assoc()) echo "<option value='{$v['email']}'>{$v['nom']}</option>";
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mot de passe</label>
                            <input type="password" name="password" class="form-control" value="123" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Se Connecter</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
