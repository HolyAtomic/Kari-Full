<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Entretiens - Kraya</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">

  <header class="bg-blue-700 text-white">
    <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center gap-4">
      <a href="../index.php" class="text-xl font-bold mr-4">Kraya</a>
      <nav class="flex flex-wrap gap-1 text-sm"><a href="../index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Accueil</a><a href="../clients/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Clients</a><a href="../vehicules/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Véhicules</a><a href="../reservations/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Réservations</a><a href="../paiements/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Paiements</a><a href="../entretiens/index.php" class="px-3 py-2 rounded-lg bg-white/20 font-semibold">Entretiens</a></nav>
    </div>
  </header>

  <main class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
      <h1 class="text-2xl font-bold">Entretiens</h1>
      <a href="create.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">+ Ajouter un entretien</a>
    </div>
    <form method="get" class="flex flex-wrap gap-2 mb-4">
      <select name="voiture" class="w-full border border-slate-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500 max-w-md bg-white"><option value="1" selected>12345-A-6 - Dacia Logan</option><option value="2">23456-B-6 - Renault Clio</option><option value="3">34567-D-6 - Peugeot 208</option><option value="4">45678-H-6 - Hyundai Tucson</option></select>
      <button class="bg-slate-700 hover:bg-slate-800 text-white px-4 rounded-lg">Voir l'historique</button>
    </form>
    <div class="bg-white rounded-xl shadow p-5 mb-6 flex flex-wrap justify-between gap-4">
      <div><p class="text-sm text-slate-500">Véhicule</p><p class="text-lg font-semibold">12345-A-6 - Dacia Logan</p></div>
      <div><p class="text-sm text-slate-500">Coût total des entretiens</p><p class="text-2xl font-bold">1 950,00 DH</p></div>
    </div>
    <div class="bg-white rounded-xl shadow overflow-x-auto">
      <table class="w-full text-left">
        <thead class="bg-slate-50 text-sm text-slate-600"><tr><th class="p-3">Type</th><th class="p-3">Date prévue</th><th class="p-3">Date réalisée</th><th class="p-3">Coût</th></tr></thead>
        <tbody>
        <!-- Une ligne par élément (boucle foreach en .php) -->
        <tr class="border-t hover:bg-slate-50"><td class="p-3">Vidange</td><td class="p-3">2026-12-28</td><td class="p-3"><span class="text-slate-400">Pas encore</span></td><td class="p-3">450,00 DH</td></tr>
        <tr class="border-t hover:bg-slate-50"><td class="p-3">Pneus</td><td class="p-3">2026-09-12</td><td class="p-3">2026-09-12</td><td class="p-3">1 200,00 DH</td></tr>
        <tr class="border-t hover:bg-slate-50"><td class="p-3">Freins</td><td class="p-3">2026-05-03</td><td class="p-3">2026-05-04</td><td class="p-3">300,00 DH</td></tr>
        </tbody>
      </table>
    </div>

  </main>

</body>
</html>
