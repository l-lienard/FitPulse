<?php
session_start();
require __DIR__ . '/config_2fa.php';
require __DIR__ . '/db.php';

if (empty($_SESSION['id_en_attente'])) { header('Location: login.php'); exit; }

$_SESSION['essais'] = $_SESSION['essais'] ?? 0;
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_SESSION['essais'] >= 5) {
        session_destroy();
        header('Location: login.php?erreur=trop_d_essais');
        exit;
    }

    $stmt = $pdo->prepare('SELECT email, secret_2fa FROM adherents WHERE id = ?');
    $stmt->execute([$_SESSION['id_en_attente']]);
    $adherent = $stmt->fetch();

    $code = trim($_POST['code'] ?? '');
    $valide = false;

    if ($adherent && !empty($adherent['secret_2fa'])) {
        if (preg_match('/^\d{6}$/', $code)) {
            $valide = tfa()->verifyCode($adherent['secret_2fa'], $code);
        } elseif (preg_match('/^\d{8}$/', $code)) {
            $stmt = $pdo->prepare('SELECT id, code_hash FROM codes_secours WHERE adherent_id = ? AND utilise = 0');
            $stmt->execute([$_SESSION['id_en_attente']]);
            foreach ($stmt->fetchAll() as $ligne) {
                if (password_verify($code, $ligne['code_hash'])) {
                    $pdo->prepare('UPDATE codes_secours SET utilise = 1 WHERE id = ?')->execute([$ligne['id']]);
                    $valide = true;
                    break;
                }
            }
        }
    }

    if ($valide) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $_SESSION['id_en_attente'];
        $_SESSION['email'] = $adherent['email'];
        unset($_SESSION['id_en_attente'], $_SESSION['essais']);
        header('Location: espace_adherent.php');
        exit;
    }

    $_SESSION['essais']++;
    $erreur = 'Code incorrect.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Seconde étape - FitPulse</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>FitPulse - Seconde étape</h1>
    <p>Saisissez le code à 6 chiffres de votre application, ou un code de secours à 8 chiffres.</p>
    <form method="post">
        <label>Code
            <input name="code" inputmode="numeric" maxlength="8" autocomplete="one-time-code" required>
        </label>
        <button>Valider</button>
    </form>
    <?php if ($erreur): ?><p class="erreur"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>
</body>
</html>