<?php
 require __DIR__ .'/../config/database.php';




 try {
  $sql = "SELECT * FROM reservations r 
  INNER JOIN utilisateurs u ON r.utilisateur_id = u.id 
    INNER JOIN reservation_seance rs ON rs.reservation_id = r.id
    INNER JOIN seances s ON s.id = rs.seance_id";
  // Execute the SQL query
  $result = $conn->query($sql);
  $reservations = $result -> fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}

function get_status_style($status){
$statut_map = [
    'confirmee' => 'bg-emerald-50 text-emerald-700',
    'annulee' => 'bg-red-100 text-red-700',
    'terminee' => 'bg-blue-50 text-blue-700',
        'annulee_meteo' => 'bg-red-100 text-red-700'


];
return $statut_map[$status];
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Réservations — Liste</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-neutral-50 text-neutral-900 antialiased">
  <div class="max-w-5xl mx-auto px-6 py-12">

    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
      <div>
        <h1 class="text-2xl font-semibold tracking-tight">Réservations</h1>
        <p class="text-sm text-neutral-500 mt-1">Gérez les réservations des utilisateurs et leurs séances.</p>
      </div>
      <a href="reservations-add.html"
         class="inline-flex items-center gap-2 bg-neutral-900 text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-neutral-800 transition">
        <span>+</span> Nouvelle réservation
      </a>
    </div>

    <!-- Filters -->
    <div class="flex flex-wrap gap-3 mb-6">
      <input type="text" placeholder="Rechercher un utilisateur..."
             class="bg-white border border-neutral-200 rounded-lg px-3.5 py-2 text-sm w-full sm:w-64 focus:outline-none focus:ring-2 focus:ring-neutral-900/10 focus:border-neutral-400">
      <select class="bg-white border border-neutral-200 rounded-lg px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-neutral-900/10 focus:border-neutral-400">
        <option value="">Tous les statuts</option>
        <option value="confirmee">Confirmée</option>
        <option value="terminee">Terminée</option>
        <option value="annulee">Annulée</option>
        <option value="annulee_meteo">Annulée (météo)</option>
      </select>
    </div>

    <!-- Table -->
    <div class="bg-white border border-neutral-200 rounded-xl overflow-hidden">
      <div class="overflow-x-auto">
        <?php 
        
        if (empty($reservations)) {
            echo '<p>No reservations available</p>';
            exit;
        }
        ?>
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="border-b border-neutral-200 text-xs uppercase tracking-wider text-neutral-500">
              <th class="py-3.5 px-5 font-medium">ID</th>
              <th class="py-3.5 px-5 font-medium">Utilisateur</th>
              <th class="py-3.5 px-5 font-medium">Séances</th>
              <th class="py-3.5 px-5 font-medium">Créée le</th>
              <th class="py-3.5 px-5 font-medium">Statut</th>
              <th class="py-3.5 px-5 font-medium text-right">Total</th>
              <th class="py-3.5 px-5 font-medium text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-neutral-100 text-sm">
            <?php foreach($reservations as $res ): ?>
                    <tr class="hover:bg-neutral-50 transition">
              <td class="py-4 px-5 font-mono text-neutral-500"><?= $res ['id'] ?></td>
              <td class="py-4 px-5">
                <div class="font-medium"><?= $res ['utilisateur_id'] ?></div>
                <div class="text-xs text-neutral-500"><?= $res['email'] ?></div>
              </td>
              <td class="py-4 px-5 text-neutral-600">
                <?php echo $res['titre'] ?>
              </td>
              <td class="py-4 px-5 text-neutral-500"><?= $res ['cree_le'] ?></td>
              <td class="py-4 px-5">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= get_status_style($res ['statut']) ?> ">
                  <?= $res ['statut'] ?>
                </span>
              </td>
              <td class="py-4 px-5 text-right font-medium"><?= $res ['total'] ?></td>
              <td class="py-4 px-5 text-right whitespace-nowrap space-x-3">
                <a href="reservations-edit.html?id=104" class="text-neutral-600 hover:text-neutral-900 font-medium">Modifier</a>
                <button class="text-red-600 hover:text-red-800 font-medium">Supprimer</button>
              </td>
            </tr>
                
            <?php endforeach; ?>

          </tbody>
        </table>
      </div>
    </div>

  </div>
</body>
</html>