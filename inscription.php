<?php
session_start();
require __DIR__ . '/db.php';

$erreur = '';
$succes = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $mdp = $_POST['mot_de_passe'] ?? '';
    $abonnement = $_POST['abonnement'] ?? 'Essentiel';

    if ($nom === '' || $prenom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = 'Veuillez remplir correctement tous les champs.';
    } elseif (strlen($mdp) < 8) {
        $erreur = 'Le mot de passe doit contenir au moins 8 caractères.';
    } elseif (!in_array($abonnement, ['Essentiel', 'Premium'], true)) {
        $erreur = 'Abonnement invalide.';
    } else {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO adherents (nom, prenom, email, telephone, mot_de_passe, abonnement) VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $nom,
                $prenom,
                $email,
                $telephone !== '' ? $telephone : null,
                password_hash($mdp, PASSWORD_DEFAULT),
                $abonnement,
            ]);
            $succes = true;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $erreur = 'Cette adresse e-mail est déjà utilisée.';
            } else {
                $erreur = 'Une erreur est survenue, réessayez.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Inscription - FitPulse</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>FitPulse - Inscription</h1>
    <?php if ($succes): ?>
        <p>Inscription réussie. <a href="login.php">Se connecter</a></p>
    <?php else: ?>
        <?php if ($erreur): ?><p class="erreur"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>
        <form method="post">
            <label>Nom <input name="nom" required value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>"></label>
            <label>Prénom <input name="prenom" required value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>"></label>
            <label>E-mail <input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"></label>
            <label>Téléphone <input name="telephone" value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>"></label>
            <label>Mot de passe <input type="password" name="mot_de_passe" minlength="8" required></label>
            <label>Abonnement
                <select name="abonnement">
                    <option>Essentiel</option>
                    <option>Premium</option>
                </select>
            </label>
            <button>S'inscrire</button>
        </form>
        <p><a href="login.php">Déjà inscrit ? Se connecter</a></p>
    <?php endif; ?>
</body>
</html>