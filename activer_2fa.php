<?php
session_start();
require __DIR__ . '/config_2fa.php';
require __DIR__ . '/db.php';

if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$tfa = tfa();
$erreur = '';
$codes = [];

if (empty($_SESSION['secret_temp'])) {
    $_SESSION['secret_temp'] = $tfa->createSecret();
}
$secret = $_SESSION['secret_temp'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($tfa->verifyCode($secret, trim($_POST['code'] ?? ''))) {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare("UPDATE adherents SET secret_2fa = ?, methode_2fa = 'totp' WHERE id = ?");
        $stmt->execute([$secret, $_SESSION['user_id']]);

        $pdo->prepare('DELETE FROM codes_secours WHERE adherent_id = ?')->execute([$_SESSION['user_id']]);
        $insert = $pdo->prepare('INSERT INTO codes_secours (adherent_id, code_hash) VALUES (?, ?)');
        for ($i = 0; $i < 8; $i++) {
            $code = str_pad((string) random_int(0, 99999999), 8, '0', STR_PAD_LEFT);
            $codes[] = $code;
            $insert->execute([$_SESSION['user_id'], password_hash($code, PASSWORD_DEFAULT)]);
        }
        $pdo->commit();

        unset($_SESSION['secret_temp']);
    } else {
        $erreur = 'Code incorrect, réessayez.';
    }
}

if (!$codes) {
    $qr = $tfa->getQRCodeImageAsDataUri($_SESSION['email'], $secret);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Activer le 2FA - FitPulse</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>FitPulse - Activer le 2FA</h1>
    <?php if ($codes): ?>
        <p>Double authentification activée. Conservez ces codes de secours : ils ne seront plus affichés et chacun ne sert qu'une fois.</p>
        <ul>
            <?php foreach ($codes as $c): ?>
                <li><code><?= htmlspecialchars($c) ?></code></li>
            <?php endforeach; ?>
        </ul>
        <p><a href="espace_adherent.php">Accéder à mon espace</a></p>
    <?php else: ?>
        <p>Scannez ce QR code avec votre application d'authentification :</p>
        <img src="<?= $qr ?>" alt="QR code 2FA">
        <p>Ou saisissez la clé : <code><?= chunk_split($secret, 4, ' ') ?></code></p>
        <?php if ($erreur): ?><p class="erreur"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>
        <form method="post">
            <input name="code" inputmode="numeric" maxlength="6" autocomplete="one-time-code" required>
            <button>Activer</button>
        </form>
    <?php endif; ?>
</body>
</html>