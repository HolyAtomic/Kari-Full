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
        <!-- Une ligne par élément (boucle foreach en .php) -->
        <tr class="border-t hover:bg-slate-50"><td class="p-3">Karim El Amrani</td><td class="p-3"><span class="font-mono">12345-A-6</span></td><td class="p-3">2026-12-20</td><td class="p-3">2026-12-24</td><td class="p-3">1 000,00 DH</td><td class="p-3"><span class="px-2 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-800">En cours</span></td><td class="p-3"><form method="post" action="statut..php" class="flex gap-1"><input type="hidden" name="id" value="1"><select name="statut" class="border border-slate-300 rounded p-1 text-sm"><option value="en_attente">En attente</option><option value="confirmee">Confirmée</option><option value="en_cours" selected>En cours</option><option value="terminee">Terminée</option><option value="annulee">Annulée</option></select><button class="text-sm bg-slate-700 text-white px-2 rounded">OK</button></form></td><td class="p-3"><div class="flex gap-3 items-center"><a href="../paiements/index.php?reservation=1" class="text-slate-600 hover:underline">Paiements</a><a href="edit.php?id=1" class="text-blue-600 hover:underline">Modifier</a><form method="post" action="delete..php"><input type="hidden" name="id" value="1"><button class="text-red-600 hover:underline">Supprimer</button></form></div></td></tr>
        <tr class="border-t hover:bg-slate-50"><td class="p-3">Sara Benali</td><td class="p-3"><span class="font-mono">23456-B-6</span></td><td class="p-3">2026-12-26</td><td class="p-3">2026-12-30</td><td class="p-3">1 200,00 DH</td><td class="p-3"><span class="px-2 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">Confirmée</span></td><td class="p-3"><form method="post" action="statut..php" class="flex gap-1"><input type="hidden" name="id" value="1"><select name="statut" class="border border-slate-300 rounded p-1 text-sm"><option value="en_attente">En attente</option><option value="confirmee" selected>Confirmée</option><option value="en_cours">En cours</option><option value="terminee">Terminée</option><option value="annulee">Annulée</option></select><button class="text-sm bg-slate-700 text-white px-2 rounded">OK</button></form></td><td class="p-3"><div class="flex gap-3 items-center"><a href="../paiements/index.php?reservation=1" class="text-slate-600 hover:underline">Paiements</a><a href="edit.php?id=1" class="text-blue-600 hover:underline">Modifier</a><form method="post" action="delete..php"><input type="hidden" name="id" value="1"><button class="text-red-600 hover:underline">Supprimer</button></form></div></td></tr>
        <tr class="border-t hover:bg-slate-50"><td class="p-3">Mehdi Ouazzani</td><td class="p-3"><span class="font-mono">34567-D-6</span></td><td class="p-3">2026-12-28</td><td class="p-3">2027-01-02</td><td class="p-3">1 750,00 DH</td><td class="p-3"><span class="px-2 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">En attente</span></td><td class="p-3"><form method="post" action="statut..php" class="flex gap-1"><input type="hidden" name="id" value="1"><select name="statut" class="border border-slate-300 rounded p-1 text-sm"><option value="en_attente" selected>En attente</option><option value="confirmee">Confirmée</option><option value="en_cours">En cours</option><option value="terminee">Terminée</option><option value="annulee">Annulée</option></select><button class="text-sm bg-slate-700 text-white px-2 rounded">OK</button></form></td><td class="p-3"><div class="flex gap-3 items-center"><a href="../paiements/index.php?reservation=1" class="text-slate-600 hover:underline">Paiements</a><a href="edit.php?id=1" class="text-blue-600 hover:underline">Modifier</a><form method="post" action="delete..php"><input type="hidden" name="id" value="1"><button class="text-red-600 hover:underline">Supprimer</button></form></div></td></tr>
        <tr class="border-t hover:bg-slate-50"><td class="p-3">Nadia Haddou</td><td class="p-3"><span class="font-mono">45678-H-6</span></td><td class="p-3">2026-12-10</td><td class="p-3">2026-12-12</td><td class="p-3">1 200,00 DH</td><td class="p-3"><span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">Terminée</span></td><td class="p-3"><form method="post" action="statut..php" class="flex gap-1"><input type="hidden" name="id" value="1"><select name="statut" class="border border-slate-300 rounded p-1 text-sm"><option value="en_attente">En attente</option><option value="confirmee">Confirmée</option><option value="en_cours">En cours</option><option value="terminee" selected>Terminée</option><option value="annulee">Annulée</option></select><button class="text-sm bg-slate-700 text-white px-2 rounded">OK</button></form></td><td class="p-3"><div class="flex gap-3 items-center"><a href="../paiements/index.php?reservation=1" class="text-slate-600 hover:underline">Paiements</a><a href="edit.php?id=1" class="text-blue-600 hover:underline">Modifier</a><form method="post" action="delete..php"><input type="hidden" name="id" value="1"><button class="text-red-600 hover:underline">Supprimer</button></form></div></td></tr>
        </tbody>
      </table>
    </div>

  </main>

</body>
</html>
