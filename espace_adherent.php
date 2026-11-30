<?php
session_start();
require __DIR__ . '/db.php';

if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $coursId = (int) ($_POST['cours_id'] ?? 0);

    $stmt = $pdo->prepare(
        'SELECT c.places, (SELECT COUNT(*) FROM reservations r WHERE r.cours_id = c.id) AS prises
         FROM cours c WHERE c.id = ?'
    );
    $stmt->execute([$coursId]);
    $cours = $stmt->fetch();

    if (!$cours) {
        $message = 'Cours introuvable.';
    } elseif ($cours['prises'] >= $cours['places']) {
        $message = 'Ce cours est complet.';
    } else {
        try {
            $pdo->prepare('INSERT INTO reservations (adherent_id, cours_id) VALUES (?, ?)')
                ->execute([$_SESSION['user_id'], $coursId]);
            $message = 'Réservation confirmée.';
        } catch (PDOException $e) {
            $message = 'Vous êtes déjà inscrit à ce cours.';
        }
    }
}

$stmt = $pdo->prepare('SELECT prenom, nom, abonnement, methode_2fa FROM adherents WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$adherent = $stmt->fetch();

$stmt = $pdo->prepare(
    'SELECT c.id, c.nom, c.horaire, c.places,
            (SELECT COUNT(*) FROM reservations r WHERE r.cours_id = c.id) AS prises,
            (SELECT COUNT(*) FROM reservations r WHERE r.cours_id = c.id AND r.adherent_id = ?) AS inscrit
     FROM cours c ORDER BY c.horaire'
);
$stmt->execute([$_SESSION['user_id']]);
$cours = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Espace adhérent - FitPulse</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Espace adhérent</h1>
    <p>Bonjour <?= htmlspecialchars($adherent['prenom'] . ' ' . $adherent['nom']) ?> - abonnement <?= htmlspecialchars($adherent['abonnement']) ?></p>
    <p>
        Double authentification :
        <?php if ($adherent['methode_2fa'] === 'totp'): ?>
            activée (TOTP)
        <?php else: ?>
            non activée - <a href="activer_2fa.php">l'activer</a>
        <?php endif; ?>
    </p>

    <?php if ($message): ?><p><?= htmlspecialchars($message) ?></p><?php endif; ?>

    <h2>Planning des cours collectifs</h2>
    <table>
        <tr><th>Cours</th><th>Date et heure</th><th>Places</th><th></th></tr>
        <?php foreach ($cours as $c): ?>
            <tr>
                <td><?= htmlspecialchars($c['nom']) ?></td>
                <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($c['horaire']))) ?></td>
                <td><?= (int) $c['prises'] ?> / <?= (int) $c['places'] ?></td>
                <td>
                    <?php if ($c['inscrit']): ?>
                        Réservé
                    <?php else: ?>
                        <form method="post">
                            <input type="hidden" name="cours_id" value="<?= (int) $c['id'] ?>">
                            <button>Réserver</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <p><a href="logout.php">Se déconnecter</a></p>
</body>
</html>