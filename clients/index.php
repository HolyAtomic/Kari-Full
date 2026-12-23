<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Clients - Kraya</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">

  <header class="bg-blue-700 text-white">
    <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center gap-4">
      <a href="../index.php" class="text-xl font-bold mr-4">Kraya</a>
      <nav class="flex flex-wrap gap-1 text-sm"><a href="../index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Accueil</a><a href="../clients/index.php" class="px-3 py-2 rounded-lg bg-white/20 font-semibold">Clients</a><a href="../vehicules/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Véhicules</a><a href="../reservations/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Réservations</a><a href="../paiements/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Paiements</a><a href="../entretiens/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Entretiens</a></nav>
    </div>
  </header>

  <main class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
      <h1 class="text-2xl font-bold">Clients</h1>
      <a href="create.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">+ Ajouter un client</a>
    </div>
    <!-- Messages : à afficher seulement si ?msg=... -->
    <p class="bg-green-100 text-green-800 p-3 rounded-lg mb-3">Client supprimé.</p>
    <p class="bg-red-100 text-red-800 p-3 rounded-lg mb-4">Suppression refusée : ce client a des réservations.</p>
    <form method="get" class="flex gap-2 mb-4">
      <input type="text" name="q" placeholder="Rechercher par nom..." class="w-full border border-slate-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500 max-w-sm bg-white">
      <button class="bg-slate-700 hover:bg-slate-800 text-white px-4 rounded-lg">Rechercher</button>
    </form>
    <div class="bg-white rounded-xl shadow overflow-x-auto">
      <table class="w-full text-left">
        <thead class="bg-slate-50 text-sm text-slate-600"><tr><th class="p-3">Nom</th><th class="p-3">Prénom</th><th class="p-3">Téléphone</th><th class="p-3">Email</th><th class="p-3">Ville</th><th class="p-3">Actions</th></tr></thead>
        <tbody>
        <!-- Une ligne par élément (boucle foreach en .php) -->
        <tr class="border-t hover:bg-slate-50"><td class="p-3">El Amrani</td><td class="p-3">Karim</td><td class="p-3">0612345601</td><td class="p-3">karim@exemple.ma</td><td class="p-3">Nador</td><td class="p-3"><div class="flex gap-3 items-center"><a href="edit.php?id=1" class="text-blue-600 hover:underline">Modifier</a><form method="post" action="delete..php"><input type="hidden" name="id" value="1"><button class="text-red-600 hover:underline">Supprimer</button></form></div></td></tr>
        <tr class="border-t hover:bg-slate-50"><td class="p-3">Benali</td><td class="p-3">Sara</td><td class="p-3">0623456702</td><td class="p-3">-</td><td class="p-3">Nador</td><td class="p-3"><div class="flex gap-3 items-center"><a href="edit.php?id=1" class="text-blue-600 hover:underline">Modifier</a><form method="post" action="delete..php"><input type="hidden" name="id" value="1"><button class="text-red-600 hover:underline">Supprimer</button></form></div></td></tr>
        <tr class="border-t hover:bg-slate-50"><td class="p-3">Ouazzani</td><td class="p-3">Mehdi</td><td class="p-3">0634567803</td><td class="p-3">mehdi@exemple.ma</td><td class="p-3">Selouane</td><td class="p-3"><div class="flex gap-3 items-center"><a href="edit.php?id=1" class="text-blue-600 hover:underline">Modifier</a><form method="post" action="delete..php"><input type="hidden" name="id" value="1"><button class="text-red-600 hover:underline">Supprimer</button></form></div></td></tr>
        <tr class="border-t hover:bg-slate-50"><td class="p-3">Haddou</td><td class="p-3">Nadia</td><td class="p-3">0645678904</td><td class="p-3">-</td><td class="p-3">Nador</td><td class="p-3"><div class="flex gap-3 items-center"><a href="edit.php?id=1" class="text-blue-600 hover:underline">Modifier</a><form method="post" action="delete..php"><input type="hidden" name="id" value="1"><button class="text-red-600 hover:underline">Supprimer</button></form></div></td></tr>
        </tbody>
      </table>
    </div>

  </main>

</body>
</html>
