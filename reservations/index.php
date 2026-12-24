<?php
  require_once __DIR__ . '/../config/db.php';
  $pdo = db();
  $st = $pdo->prepare("SELECT reservations.*, clients.nom, clients.prenom, voitures.immatriculation FROM reservations JOIN clients ON clients.id_client = reservations.id_client JOIN voitures ON voitures.id_voiture = reservations.id_voiture");
  $st-> execute();
  $reservations = $st->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Réservations - Kraya</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">

  <header class="bg-blue-700 text-white">
    <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center gap-4">
      <a href="../index.php" class="text-xl font-bold mr-4">Kraya</a>
      <nav class="flex flex-wrap gap-1 text-sm"><a href="../index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Accueil</a><a href="../clients/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Clients</a><a href="../vehicules/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Véhicules</a><a href="../reservations/index.php" class="px-3 py-2 rounded-lg bg-white/20 font-semibold">Réservations</a><a href="../paiements/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Paiements</a><a href="../entretiens/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Entretiens</a></nav>
    </div>
  </header>

  <main class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
      <h1 class="text-2xl font-bold">Réservations</h1>
      <a href="create.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">+ Nouvelle réservation</a>
    </div>
    <!-- Messages : à afficher seulement si ?msg=... -->
    <p class="bg-green-100 text-green-800 p-3 rounded-lg mb-3">Réservation enregistrée.</p>
    <p class="bg-red-100 text-red-800 p-3 rounded-lg mb-4">Suppression refusée : cette réservation a des paiements.</p>
    <div class="bg-white rounded-xl shadow overflow-x-auto">
      <table class="w-full text-left">
        <thead class="bg-slate-50 text-sm text-slate-600"><tr><th class="p-3">Client</th><th class="p-3">Véhicule</th><th class="p-3">Du</th><th class="p-3">Au</th><th class="p-3">Prix total</th><th class="p-3">Statut</th><th class="p-3">Changer le statut</th><th class="p-3">Actions</th></tr></thead>
        <tbody>
          <?php foreach ($reservations as $r): ?>
            <tr class="border-t">
              <td class="p-3"><?= e($r['nom']) ?> <?= e($r['prenom']) ?></td>
              <td class="p-3"><?= e($r['immatriculation']) ?></td>
              <td class="p-3"><?= e($r['date_debut']) ?></td>
              <td class="p-3"><?= e($r['date_fin']) ?></td>
              <td class="p-3"><?= e($r['prix_par_jour_applique']) ?> c / jour</td>
              <td class="p-3"><?= e($r['statut']) ?></td>
              <td class="p-3"></td>
              <td class="p-3">
                <a href="edit.php?id=<?= e($r['id_reservation']) ?>">Modifier</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  </main>

</body>
</html>
