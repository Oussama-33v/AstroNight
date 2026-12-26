<?php
session_start();
require __DIR__ . '/../config/database.php';
require __DIR__ . '/validation.php';

$errors = [];
$old = [
    'titre' => '',
    'description' => '',
    'date_seance' => '',
    'capacite' => '',
    'prix' => '',
    'niveau' => 'debutant',
    'age_minimum' => '0',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Récupération et nettoyage
    foreach (array_keys($old) as $champ) {
        $old[$champ] = trim($_POST[$champ] ?? '');
    }

    // 2. Validation
    $errors = validerSeance($old);

    // 3. Insertion si aucune erreur
    if (empty($errors)) {
        $sql = 'INSERT INTO seances (titre, description, date_seance, capacite, prix, niveau, age_minimum)
                VALUES (:titre, :description, :date_seance, :capacite, :prix, :niveau, :age_minimum)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':titre'       => $old['titre'],
            ':description' => $old['description'],
            ':date_seance' => date('Y-m-d H:i:s', strtotime($old['date_seance'])),
            ':capacite'    => (int) $old['capacite'],
            ':prix'        => (float) $old['prix'],
            ':niveau'      => $old['niveau'],
            ':age_minimum' => (int) $old['age_minimum'],
        ]);

        $_SESSION['flash'] = 'La séance a été ajoutée avec succès.';
        header('Location: index.php');
        exit;
    }
}

$libelleBouton = 'Enregistrer';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter une séance - AstroNight</title>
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
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-white">Ajouter une séance</h1>
            <p class="text-sm text-slate-400 mt-1">
                Remplissez les informations ci-dessous pour programmer une nouvelle soirée d'observation.
            </p>
        </div>

        <!-- Form Card -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">
            <?php require __DIR__ . '/form.php'; ?>
        </div>

    </main>

</body>
</html>