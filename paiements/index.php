<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Paiements - Kraya</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">

  <header class="bg-blue-700 text-white">
    <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center gap-4">
      <a href="../index.php" class="text-xl font-bold mr-4">Kraya</a>
      <nav class="flex flex-wrap gap-1 text-sm"><a href="../index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Accueil</a><a href="../clients/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Clients</a><a href="../vehicules/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Véhicules</a><a href="../reservations/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Réservations</a><a href="../paiements/index.php" class="px-3 py-2 rounded-lg bg-white/20 font-semibold">Paiements</a><a href="../entretiens/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Entretiens</a></nav>
    </div>
  </header>

  <main class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
      <h1 class="text-2xl font-bold">Paiements</h1>
      <a href="create.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">+ Ajouter un paiement</a>
    </div>
    <form method="get" class="flex flex-wrap gap-2 mb-4">
      <select name="reservation" class="w-full border border-slate-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500 max-w-md bg-white"><option value="">-- Toutes les réservations --</option><option value="1" selected>#1 - Karim El Amrani - 12345-A-6</option><option value="2">#2 - Sara Benali - 23456-B-6</option></select>
      <button class="bg-slate-700 hover:bg-slate-800 text-white px-4 rounded-lg">Afficher</button>
    </form>
    <!-- Résumé : à afficher quand une réservation est choisie -->
    <div class="grid sm:grid-cols-3 gap-4 mb-6">
      <div class="bg-white rounded-xl shadow p-5">
        <p class="text-sm text-slate-500">Prix total</p>
        <p class="text-2xl font-bold mt-1 ">1 000,00 DH</p>
      </div>
      <div class="bg-white rounded-xl shadow p-5">
        <p class="text-sm text-slate-500">Déjà payé</p>
        <p class="text-2xl font-bold mt-1 text-green-700">600,00 DH</p>
      </div>
      <div class="bg-white rounded-xl shadow p-5">
        <p class="text-sm text-slate-500">Reste à payer</p>
        <p class="text-2xl font-bold mt-1 text-red-700">400,00 DH</p>
      </div>
    </div>
    <div class="bg-white rounded-xl shadow overflow-x-auto">
      <table class="w-full text-left">
        <thead class="bg-slate-50 text-sm text-slate-600"><tr><th class="p-3">Réservation</th><th class="p-3">Client</th><th class="p-3">Date</th><th class="p-3">Montant</th><th class="p-3">Mode</th></tr></thead>
        <tbody>
        <!-- Une ligne par élément (boucle foreach en .php) -->
        <tr class="border-t hover:bg-slate-50"><td class="p-3">#1</td><td class="p-3">Karim El Amrani</td><td class="p-3">2026-12-20</td><td class="p-3">400,00 DH</td><td class="p-3">Espèces</td></tr>
        <tr class="border-t hover:bg-slate-50"><td class="p-3">#1</td><td class="p-3">Karim El Amrani</td><td class="p-3">2026-12-22</td><td class="p-3">200,00 DH</td><td class="p-3">Carte</td></tr>
        <tr class="border-t hover:bg-slate-50"><td class="p-3">#2</td><td class="p-3">Sara Benali</td><td class="p-3">2026-12-21</td><td class="p-3">500,00 DH</td><td class="p-3">Virement</td></tr>
        </tbody>
      </table>
    </div>

  </main>

</body>
</html>
