

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Accueil - Kraya</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">

  <header class="bg-blue-700 text-white">
    <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center gap-4">
      <a href="index.php" class="text-xl font-bold mr-4">Kraya</a>
      <nav class="flex flex-wrap gap-1 text-sm"><a href="index.php" class="px-3 py-2 rounded-lg bg-white/20 font-semibold">Accueil</a><a href="clients/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Clients</a><a href="vehicules/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Véhicules</a><a href="reservations/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Réservations</a><a href="paiements/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Paiements</a><a href="entretiens/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Entretiens</a></nav>
    </div>
  </header>

  <main class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
      <h1 class="text-2xl font-bold">Tableau de bord</h1>
      
    </div>
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
      <a href="clients/index.php" class="bg-white rounded-xl shadow p-5 hover:shadow-md">
        <p class="text-sm text-slate-500">Clients</p>
        <p class="text-3xl font-bold mt-1">10</p>
      </a>
      <a href="vehicules/index.php" class="bg-white rounded-xl shadow p-5 hover:shadow-md">
        <p class="text-sm text-slate-500">Véhicules</p>
        <p class="text-3xl font-bold mt-1">8</p>
      </a>
      <a href="reservations/index.php" class="bg-white rounded-xl shadow p-5 hover:shadow-md">
        <p class="text-sm text-slate-500">Réservations</p>
        <p class="text-3xl font-bold mt-1">12</p>
      </a>
      <a href="paiements/index.php" class="bg-white rounded-xl shadow p-5 hover:shadow-md">
        <p class="text-sm text-slate-500">Paiements</p>
        <p class="text-3xl font-bold mt-1">15</p>
      </a>
      <a href="entretiens/index.php" class="bg-white rounded-xl shadow p-5 hover:shadow-md">
        <p class="text-sm text-slate-500">Entretiens</p>
        <p class="text-3xl font-bold mt-1">6</p>
      </a>
    </div>
    <h2 class="text-lg font-semibold mb-3">Dernières réservations</h2>
    <div class="bg-white rounded-xl shadow overflow-x-auto">
      <table class="w-full text-left">
        <thead class="bg-slate-50 text-sm text-slate-600"><tr><th class="p-3">Client</th><th class="p-3">Véhicule</th><th class="p-3">Du</th><th class="p-3">Au</th><th class="p-3">Statut</th></tr></thead>
        <tbody>
        <!-- Une ligne par élément (boucle foreach en .php) -->
        <tr class="border-t hover:bg-slate-50"><td class="p-3">Karim El Amrani</td><td class="p-3">12345-A-6</td><td class="p-3">2026-12-20</td><td class="p-3">2026-12-24</td><td class="p-3"><span class="px-2 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-800">En cours</span></td></tr>
        <tr class="border-t hover:bg-slate-50"><td class="p-3">Sara Benali</td><td class="p-3">23456-B-6</td><td class="p-3">2026-12-26</td><td class="p-3">2026-12-30</td><td class="p-3"><span class="px-2 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">Confirmée</span></td></tr>
        <tr class="border-t hover:bg-slate-50"><td class="p-3">Mehdi Ouazzani</td><td class="p-3">34567-D-6</td><td class="p-3">2026-12-28</td><td class="p-3">2027-01-02</td><td class="p-3"><span class="px-2 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">En attente</span></td></tr>
        </tbody>
      </table>
    </div>

  </main>

</body>
</html>
