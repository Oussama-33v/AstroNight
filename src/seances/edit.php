<?php
session_start();
require __DIR__ . '/../config/database.php';
require __DIR__ . '/validation.php';

// 1. Récupérer et vérifier l'identifiant
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

// 2. Charger la séance existante
$stmt = $pdo->prepare('SELECT * FROM seances WHERE id = :id');
$stmt->execute([':id' => $id]);
$seance = $stmt->fetch();

if (!$seance) {
    $_SESSION['flash'] = 'Séance introuvable.';
    header('Location: index.php');
    exit;
}

$errors = [];
// Valeurs initiales du formulaire = valeurs en base
$old = [
    'titre'       => $seance['titre'],
    'description' => $seance['description'],
    'date_seance' => date('Y-m-d\TH:i', strtotime($seance['date_seance'])),
    'capacite'    => (string) $seance['capacite'],
    'prix'        => (string) $seance['prix'],
    'niveau'      => $seance['niveau'],
    'age_minimum' => (string) $seance['age_minimum'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($old) as $champ) {
        $old[$champ] = trim($_POST[$champ] ?? '');
    }

    $errors = validerSeance($old);

    if (empty($errors)) {
        $sql = 'UPDATE seances
                SET titre = :titre, description = :description, date_seance = :date_seance,
                    capacite = :capacite, prix = :prix, niveau = :niveau, age_minimum = :age_minimum
                WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':titre'       => $old['titre'],
            ':description' => $old['description'],
            ':date_seance' => date('Y-m-d H:i:s', strtotime($old['date_seance'])),
            ':capacite'    => (int) $old['capacite'],
            ':prix'        => (float) $old['prix'],
            ':niveau'      => $old['niveau'],
            ':age_minimum' => (int) $old['age_minimum'],
            ':id'          => $id,
        ]);

        $_SESSION['flash'] = 'La séance a été modifiée avec succès.';
        header('Location: index.php');
        exit;
    }
}

$libelleBouton = 'Mettre à jour';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier une séance - AstroNight</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col">

    <!-- Navbar -->
    <header class="border-b border-slate-800 bg-slate-900/80 sticky top-0 z-10 backdrop-blur">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="index.php" class="flex items-center gap-2 font-bold text-lg tracking-tight text-white">
                <span class="text-amber-400 text-xl">🪐</span>
                <span>Astro<span class="text-amber-400">Night</span></span>
                <span class="ml-2 text-xs font-medium text-slate-400 border border-slate-700 px-2 py-0.5 rounded-full">
                    Back Office
                </span>
            </a>

            <nav class="flex items-center gap-5 text-sm font-medium">
                <a href="index.php" class="text-slate-400 hover:text-white transition">Séances</a>
                <a href="../reservations/index.php" class="text-slate-400 hover:text-white transition">Réservations</a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 py-8 flex-1 w-full">

        <!-- Back Link -->
        <a href="index.php" class="inline-flex items-center gap-1.5 text-sm text-slate-400 hover:text-amber-400 transition mb-6">
            <span>&larr;</span>
            <span>Retour à la liste des séances</span>
        </a>

        <!-- Page Header -->
        <div class="mb-6">
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-white">Modifier une séance</h1>
            <p class="text-sm text-slate-400 mt-1">
                Mettez à jour les informations de <span class="text-slate-200 font-medium"><?= htmlspecialchars($seance['titre']) ?></span>.
            </p>
        </div>

        <!-- Form Card -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">
            <?php require __DIR__ . '/form.php'; ?>
        </div>

    </main>

</body>
</html>