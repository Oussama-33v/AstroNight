<?php
session_start();
require __DIR__ . '/../config/database.php';

$stmt = $pdo->query('SELECT * FROM seances ORDER BY date_seance ASC');
$seances = $stmt->fetchAll();

// Message flash (confirmation après ajout, modification, suppression)
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Séances - AstroNight</title>
</head>
<body>
    <h1>Séances</h1>

    <?php if ($flash): ?>
        <p class="message"><?= htmlspecialchars($flash) ?></p>
    <?php endif; ?>

    <a href="create.php">+ Ajouter une séance</a>

    <?php if (empty($seances)): ?>
        <p>Aucune séance pour le moment.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Date</th>
                    <th>Capacité</th>
                    <th>Prix</th>
                    <th>Niveau</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($seances as $s): ?>
                    <tr>
                        <td><?= htmlspecialchars($s['titre']) ?></td>
                        <td><?= htmlspecialchars($s['date_seance']) ?></td>
                        <td><?= (int) $s['capacite'] ?></td>
                        <td><?= number_format($s['prix'], 2) ?> DH</td>
                        <td><?= htmlspecialchars($s['niveau']) ?></td>
                        <td>
                            <a href="edit.php?id=<?= (int) $s['id'] ?>">Modifier</a>
                            <!-- Le bouton supprimer sera ajouté à l'étape 6 -->
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>

