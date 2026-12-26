<?php
session_start();
require __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if ($id) {
    $stmt = $pdo->prepare('DELETE FROM seances WHERE id = :id');
    $stmt->execute([':id' => $id]);

    $_SESSION['flash'] = $stmt->rowCount() > 0
        ? 'La séance a été supprimée.'
        : 'Séance introuvable.';
} else {
    $_SESSION['flash'] = 'Identifiant invalide.';
}

header('Location: index.php');
exit;
