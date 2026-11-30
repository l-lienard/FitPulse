<?php
session_start();
require __DIR__ . '/db.php';

$erreur = '';

if (($_GET['erreur'] ?? '') === 'trop_d_essais') {
    $erreur = 'Trop d\'essais incorrects. Veuillez vous reconnecter.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    $stmt = $pdo->prepare('SELECT * FROM adherents WHERE email = ?');
    $stmt->execute([$email]);
    $adherent = $stmt->fetch();

    if ($adherent && password_verify($_POST['mot_de_passe'] ?? '', $adherent['mot_de_passe'])) {
        if ($adherent['methode_2fa'] === 'totp') {
            session_regenerate_id(true);
            unset($_SESSION['essais']);
            $_SESSION['id_en_attente'] = $adherent['id'];
            header('Location: verifier_2fa.php');
        } else {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $adherent['id'];
            $_SESSION['email'] = $adherent['email'];
            header('Location: espace_adherent.php');
        }
        exit;
    }
    $erreur = 'Identifiants incorrects.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Connexion - FitPulse</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>FitPulse - Connexion</h1>
    <?php if ($erreur): ?><p class="erreur"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>
    <form method="post">
        <label>E-mail <input type="email" name="email" required></label>
        <label>Mot de passe <input type="password" name="mot_de_passe" required></label>
        <button>Se connecter</button>
    </form>
    <p><a href="inscription.php">Créer un compte</a></p>
</body>
</html>