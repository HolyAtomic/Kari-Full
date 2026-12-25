<?php
  require_once __DIR__ . '/../config/db.php';
  $pdo = db();
  $st = $pdo->prepare("SELECT * FROM voitures");
  $st->execute();
  $voitures = $st->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Véhicules - Kraya</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">

  <header class="bg-blue-700 text-white">
    <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center gap-4">
      <a href="../index.php" class="text-xl font-bold mr-4">Kraya</a>
      <nav class="flex flex-wrap gap-1 text-sm"><a href="../index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Accueil</a><a href="../clients/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Clients</a><a href="../vehicules/index.php" class="px-3 py-2 rounded-lg bg-white/20 font-semibold">Véhicules</a><a href="../reservations/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Réservations</a><a href="../paiements/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Paiements</a><a href="../entretiens/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Entretiens</a></nav>
    </div>
  </header>

  <main class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
      <h1 class="text-2xl font-bold">Véhicules</h1>
      <a href="create.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">+ Ajouter un véhicule</a>
    </div>
    <!-- Messages : à afficher seulement si ?msg=... -->
    <p class="bg-green-100 text-green-800 p-3 rounded-lg mb-3">Véhicule supprimé.</p>
    <p class="bg-red-100 text-red-800 p-3 rounded-lg mb-4">Suppression refusée : ce véhicule a des réservations.</p>
    <div class="bg-white rounded-xl shadow overflow-x-auto">
      <table class="w-full text-left">
        <thead class="bg-slate-50 text-sm text-slate-600"><tr><th class="p-3">Immatriculation</th><th class="p-3">Marque</th><th class="p-3">Modèle</th><th class="p-3">Année</th><th class="p-3">Carburant</th><th class="p-3">Prix / jour</th><th class="p-3">Kilometrage</th><th class="p-3">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($voitures as $v): ?>
          <tr class="border-t">
            <td class="p-3"><?= e($v['immatriculation']) ?></td>
            <td class="p-3"><?= e($v['marque']) ?></td>
            <td class="p-3"><?= e($v['modele']) ?></td>
            <td class="p-3"><?= e($v['annee']) ?></td>
            <td class="p-3"><?= e($v['carburant']) ?></td>
            <td class="p-3"><?= e($v['prix_par_jour']) ?> Centime</td>
            <td class="p-3"><?= e($v['kilometrage']) ?> c</td>
            <td class="p-3">
              <a href="edit.php?id=<?= e($v['id_voiture']) ?>">Modifier</a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  </main>

</body>
</html>
