<?php
$hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
$pass = '123';
if (password_verify($pass, $hash)) {
    echo "VERIFICATION REUSSIE : Le serveur PHP accepte le mot de passe.";
} else {
    echo "VERIFICATION ECHOUEE : Le serveur PHP rejette le hash.";
}
?>
