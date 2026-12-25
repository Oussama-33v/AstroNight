<?php
require __DIR__ . '/../config/database.php';

try {
    $sql = "
        SELECT
            r.id AS reservation_id,
            r.utilisateur_id,
            r.statut,
            r.total,
            r.cree_le,
            u.email,
            GROUP_CONCAT(s.titre SEPARATOR ', ') AS seances_titres
        FROM reservations r
        INNER JOIN utilisateurs u ON r.utilisateur_id = u.id
        LEFT JOIN reservation_seance rs ON rs.reservation_id = r.id
        LEFT JOIN seances s ON s.id = rs.seance_id
        GROUP BY r.id, r.utilisateur_id, r.statut, r.total, r.cree_le, u.email
        ORDER BY r.cree_le DESC
    ";
    $result = $pdo->query($sql); // Change $pdo to $conn if your database.php uses $conn
    $reservations = $result->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Erreur : " . $e->getMessage();
    $reservations = [];
}

function get_status_style($status)
{
    $statut_map = [
        'confirmee'     => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30',
        'terminee'      => 'bg-sky-500/10 text-sky-400 border border-sky-500/30',
        'annulee'       => 'bg-rose-500/10 text-rose-400 border border-rose-500/30',
        'annulee_meteo' => 'bg-amber-500/10 text-amber-400 border border-amber-500/30',
    ];
    return $statut_map[$status] ?? 'bg-slate-800 text-slate-300 border border-slate-700';
}

function get_status_label($status)
{
    $labels = [
        'confirmee'     => 'Confirmée',
        'terminee'      => 'Terminée',
        'annulee'       => 'Annulée',
        'annulee_meteo' => 'Annulée (météo)',
    ];
    return $labels[$status] ?? $status;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservations - AstroNight</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col">

    <!-- Navbar -->
    <header class="border-b border-slate-800 bg-slate-900/80 sticky top-0 z-10 backdrop-blur">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="../seances/index.php" class="flex items-center gap-2 font-bold text-lg tracking-tight text-white">
                <span class="text-amber-400 text-xl">🪐</span>
                <span>Astro<span class="text-amber-400">Night</span></span>
                <span class="ml-2 text-xs font-medium text-slate-400 border border-slate-700 px-2 py-0.5 rounded-full">
                    Back Office
                </span>
            </a>

            <nav class="flex items-center gap-5 text-sm font-medium">
                <a href="../seances/index.php" class="text-slate-400 hover:text-white transition">Séances</a>
                <a href="index.php" class="text-amber-400">Réservations</a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-8 flex-1 w-full">

        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-white">Réservations</h1>
                <p class="text-sm text-slate-400 mt-1">
                    Gérez les réservations des utilisateurs et leurs séances (<?= count($reservations) ?> réservation<?= count($reservations) > 1 ? 's' : '' ?>).
                </p>
            </div>
            <a
                href="create.php"
                class="inline-flex items-center justify-center gap-2 bg-amber-400 hover:bg-amber-300 text-slate-950 font-semibold text-sm px-4 py-2.5 rounded-xl transition"
            >
                <span>+ Nouvelle réservation</span>
            </a>
        </div>

        <!-- DB Error (if any) -->
        <?php if (!empty($error)): ?>
            <div class="mb-6 bg-rose-500/10 border border-rose-500/30 text-rose-300 text-sm px-4 py-3 rounded-xl">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <!-- Filters (GET form, no JS) -->
        <form action="" method="GET" class="bg-slate-900 border border-slate-800 rounded-2xl p-4 mb-6 flex flex-wrap gap-3">
            <input
                type="text"
                name="search"
                placeholder="Rechercher un utilisateur..."
                class="bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2 text-sm text-white placeholder-slate-500 w-full sm:w-64 focus:outline-none focus:border-amber-400"
            >
            <select
                name="statut"
                class="bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2 text-sm text-white focus:outline-none focus:border-amber-400"
            >
                <option value="">Tous les statuts</option>
                <option value="confirmee">Confirmée</option>
                <option value="terminee">Terminée</option>
                <option value="annulee">Annulée</option>
                <option value="annulee_meteo">Annulée (météo)</option>
            </select>
            <button
                type="submit"
                class="bg-amber-400 hover:bg-amber-300 text-slate-950 font-semibold text-sm px-4 py-2 rounded-xl transition"
            >
                Filtrer
            </button>
        </form>

        <!-- Empty State -->
        <?php if (empty($reservations)): ?>
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-12 text-center">
                <p class="text-3xl mb-3">📋</p>
                <p class="text-slate-200 font-medium">Aucune réservation pour le moment.</p>
                <p class="text-sm text-slate-400 mt-1">Les nouvelles réservations apparaîtront ici.</p>
            </div>
        <?php else: ?>
            <!-- Reservations Table -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm whitespace-nowrap">
                        <thead class="bg-slate-950/60 border-b border-slate-800 text-xs uppercase tracking-wider text-slate-400">
                            <tr>
                                <th class="px-5 py-3.5 font-semibold">ID</th>
                                <th class="px-5 py-3.5 font-semibold">Utilisateur</th>
                                <th class="px-5 py-3.5 font-semibold">Séances</th>
                                <th class="px-5 py-3.5 font-semibold">Créée le</th>
                                <th class="px-5 py-3.5 font-semibold">Statut</th>
                                <th class="px-5 py-3.5 font-semibold text-right">Total</th>
                                <th class="px-5 py-3.5 font-semibold text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/80">
                            <?php foreach ($reservations as $res): ?>
                                <tr class="hover:bg-slate-800/40 transition">
                                    <td class="px-5 py-4 font-mono text-slate-400">
                                        #<?= (int) $res['reservation_id'] ?>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="font-semibold text-white">User #<?= (int) $res['utilisateur_id'] ?></div>
                                        <div class="text-xs text-slate-400"><?= htmlspecialchars($res['email']) ?></div>
                                    </td>
                                    <td class="px-5 py-4 text-slate-300 max-w-xs truncate">
                                        <?= htmlspecialchars($res['seances_titres'] ?? 'Aucune séance') ?>
                                    </td>
                                    <td class="px-5 py-4 text-slate-400">
                                        <?= htmlspecialchars($res['cree_le']) ?>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium <?= get_status_style($res['statut']) ?>">
                                            <?= htmlspecialchars(get_status_label($res['statut'])) ?>
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-right font-semibold text-amber-400">
                                        <?= number_format((float) $res['total'], 2) ?> DH
                                    </td>
                                    <td class="px-5 py-4 text-right space-x-2">
                                        <a
                                            href="edit.php?id=<?= (int) $res['reservation_id'] ?>"
                                            class="inline-block text-xs font-medium text-amber-400 hover:text-amber-300 border border-amber-400/30 hover:border-amber-400/60 bg-amber-400/5 px-3 py-1.5 rounded-lg transition"
                                        >
                                            Modifier
                                        </a>
                                        <form action="delete.php" method="POST" class="inline">
                                            <input type="hidden" name="id" value="<?= (int) $res['reservation_id'] ?>">
                                            <button
                                                type="submit"
                                                class="text-xs font-medium text-rose-400 hover:text-rose-300 border border-rose-500/30 hover:border-rose-400/60 bg-rose-500/5 px-3 py-1.5 rounded-lg transition"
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