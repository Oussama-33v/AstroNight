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
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col">

    <!-- Navbar -->
    <header class="border-b border-slate-800 bg-slate-900/80 sticky top-0 z-10 backdrop-blur">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="index.php" class="flex items-center gap-2 font-bold text-lg tracking-tight text-white">
                <span class="text-amber-400 text-xl">🪐</span>
                <span>Astro<span class="text-amber-400">Night</span></span>
                <span class="ml-2 text-xs font-medium text-slate-400 border border-slate-700 px-2 py-0.5 rounded-full">
                    Back Office
                </span>
            </a>

            <nav class="flex items-center gap-5 text-sm font-medium">
                <a href="index.php" class="text-amber-400">Séances</a>
                <a href="../index.php" class="text-slate-400 hover:text-white transition">
                    Voir le site &rarr;
                </a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-8 flex-1 w-full">

        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-white">Séances</h1>
                <p class="text-sm text-slate-400 mt-1">
                    Gérez le programme des soirées d'observation (<?= count($seances) ?> séance<?= count($seances) > 1 ? 's' : '' ?>).
                </p>
            </div>

            <a
                href="create.php"
                class="inline-flex items-center justify-center gap-2 bg-amber-400 hover:bg-amber-300 text-slate-950 font-semibold text-sm px-4 py-2.5 rounded-xl transition"
            >
                <span>+ Ajouter une séance</span>
            </a>
        </div>

        <!-- Flash Message -->
        <?php if ($flash): ?>
            <div class="mb-6 bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-sm px-4 py-3 rounded-xl flex items-center gap-2.5">
                <span class="font-bold">&#10003;</span>
                <span><?= htmlspecialchars($flash) ?></span>
            </div>
        <?php endif; ?>

        <!-- Empty State -->
        <?php if (empty($seances)): ?>
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-12 text-center">
                <p class="text-3xl mb-3">🔭</p>
                <p class="text-slate-200 font-medium">Aucune séance pour le moment.</p>
                <p class="text-sm text-slate-400 mt-1 mb-5">Commencez par ajouter votre première soirée d'observation.</p>
                <a
                    href="create.php"
                    class="inline-block bg-amber-400 hover:bg-amber-300 text-slate-950 font-semibold text-sm px-5 py-2.5 rounded-xl transition"
                >
                    + Ajouter une séance
                </a>
            </div>
        <?php else: ?>
            <!-- Sessions Table -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm whitespace-nowrap">
                        <thead class="bg-slate-950/60 border-b border-slate-800 text-xs uppercase tracking-wider text-slate-400">
                            <tr>
                                <th class="px-5 py-3.5 font-semibold">Titre</th>
                                <th class="px-5 py-3.5 font-semibold">Date</th>
                                <th class="px-5 py-3.5 font-semibold">Capacité</th>
                                <th class="px-5 py-3.5 font-semibold">Prix</th>
                                <th class="px-5 py-3.5 font-semibold">Niveau</th>
                                <th class="px-5 py-3.5 font-semibold text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/80">
                            <?php foreach ($seances as $s): ?>
                                <tr class="hover:bg-slate-800/40 transition">
                                    <td class="px-5 py-4 font-semibold text-white">
                                        <?= htmlspecialchars($s['titre']) ?>
                                    </td>
                                    <td class="px-5 py-4 text-slate-300">
                                        <?= htmlspecialchars($s['date_seance']) ?>
                                    </td>
                                    <td class="px-5 py-4 text-slate-300">
                                        <?= (int) $s['capacite'] ?> places
                                    </td>
                                    <td class="px-5 py-4 font-medium text-amber-400">
                                        <?= number_format($s['prix'], 2) ?> DH
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="inline-block bg-slate-800 border border-slate-700 text-slate-200 text-xs font-medium px-2.5 py-1 rounded-full">
                                            <?= htmlspecialchars($s['niveau']) ?>
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-right space-x-2">
                                        <a
                                            href="edit.php?id=<?= (int) $s['id'] ?>"
                                            class="inline-block text-xs font-medium text-amber-400 hover:text-amber-300 border border-amber-400/30 hover:border-amber-400/60 bg-amber-400/5 px-3 py-1.5 rounded-lg transition"
                                        >
                                            Modifier
                                        </a>
                                        <form method="POST" action="delete.php" class="inline"
                                            onsubmit="return confirm('Supprimer cette séance ?');">
                                            <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                                            <button
                                                type="submit"
                                                class="inline-block text-xs font-medium text-rose-400 hover:text-rose-300 border border-rose-500/30 hover:border-rose-400/60 bg-rose-500/5 px-3 py-1.5 rounded-lg transition cursor-pointer"
                                            >
                                                Supprimer
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

    </main>

</body>
</html>