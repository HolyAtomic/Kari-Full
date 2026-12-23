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
        <thead class="bg-slate-50 text-sm text-slate-600"><tr><th class="p-3">Immatriculation</th><th class="p-3">Marque</th><th class="p-3">Modèle</th><th class="p-3">Année</th><th class="p-3">Carburant</th><th class="p-3">Prix / jour</th><th class="p-3">Actions</th></tr></thead>
        <tbody>
        <!-- Une ligne par élément (boucle foreach en .php) -->
        <tr class="border-t hover:bg-slate-50"><td class="p-3"><span class="font-mono">12345-A-6</span></td><td class="p-3">Dacia</td><td class="p-3">Logan</td><td class="p-3">2021</td><td class="p-3">Diesel</td><td class="p-3">250,00 DH</td><td class="p-3"><div class="flex gap-3 items-center"><a href="../entretiens/index.php?voiture=1" class="text-slate-600 hover:underline">Entretiens</a><a href="edit.php?id=1" class="text-blue-600 hover:underline">Modifier</a><form method="post" action="delete..php"><input type="hidden" name="id" value="1"><button class="text-red-600 hover:underline">Supprimer</button></form></div></td></tr>
        <tr class="border-t hover:bg-slate-50"><td class="p-3"><span class="font-mono">23456-B-6</span></td><td class="p-3">Renault</td><td class="p-3">Clio</td><td class="p-3">2022</td><td class="p-3">Essence</td><td class="p-3">300,00 DH</td><td class="p-3"><div class="flex gap-3 items-center"><a href="../entretiens/index.php?voiture=1" class="text-slate-600 hover:underline">Entretiens</a><a href="edit.php?id=1" class="text-blue-600 hover:underline">Modifier</a><form method="post" action="delete..php"><input type="hidden" name="id" value="1"><button class="text-red-600 hover:underline">Supprimer</button></form></div></td></tr>
        <tr class="border-t hover:bg-slate-50"><td class="p-3"><span class="font-mono">34567-D-6</span></td><td class="p-3">Peugeot</td><td class="p-3">208</td><td class="p-3">2023</td><td class="p-3">Essence</td><td class="p-3">350,00 DH</td><td class="p-3"><div class="flex gap-3 items-center"><a href="../entretiens/index.php?voiture=1" class="text-slate-600 hover:underline">Entretiens</a><a href="edit.php?id=1" class="text-blue-600 hover:underline">Modifier</a><form method="post" action="delete..php"><input type="hidden" name="id" value="1"><button class="text-red-600 hover:underline">Supprimer</button></form></div></td></tr>
        <tr class="border-t hover:bg-slate-50"><td class="p-3"><span class="font-mono">45678-H-6</span></td><td class="p-3">Hyundai</td><td class="p-3">Tucson</td><td class="p-3">2022</td><td class="p-3">Diesel</td><td class="p-3">600,00 DH</td><td class="p-3"><div class="flex gap-3 items-center"><a href="../entretiens/index.php?voiture=1" class="text-slate-600 hover:underline">Entretiens</a><a href="edit.php?id=1" class="text-blue-600 hover:underline">Modifier</a><form method="post" action="delete..php"><input type="hidden" name="id" value="1"><button class="text-red-600 hover:underline">Supprimer</button></form></div></td></tr>
        </tbody>
      </table>
    </div>

  </main>

</body>
</html>
