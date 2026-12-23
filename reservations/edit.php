<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Modifier une réservation - Kraya</title>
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
    <div class="max-w-xl mx-auto bg-white rounded-xl shadow p-6">
      <h1 class="text-2xl font-bold mb-4">Modifier une réservation</h1>

      <!-- Erreurs : à afficher seulement s'il y en a -->
      <ul class="bg-red-100 text-red-800 p-3 pl-8 rounded-lg mb-4 list-disc"><li>La date de fin doit être après la date de début.</li></ul>

      <form method="post" class="space-y-4">
        <div class="grid sm:grid-cols-2 gap-4">
        <label class="block">
          <span class="text-sm font-medium">Client</span>
          <select name="id_client" class="w-full border border-slate-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500"><option value="">-- Choisir --</option><option value="1" selected>El Amrani Karim</option><option value="2">Benali Sara</option><option value="3">Ouazzani Mehdi</option><option value="4">Haddou Nadia</option></select>
        </label>
        <label class="block">
          <span class="text-sm font-medium">Véhicule</span>
          <select name="id_voiture" class="w-full border border-slate-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500"><option value="">-- Choisir --</option><option value="1" selected>12345-A-6 - Dacia Logan</option><option value="2">23456-B-6 - Renault Clio</option><option value="3">34567-D-6 - Peugeot 208</option><option value="4">45678-H-6 - Hyundai Tucson</option></select>
        </label>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
        <label class="block">
          <span class="text-sm font-medium">Date de début</span>
          <input type="date" name="date_debut" value="2026-12-20" placeholder="" class="w-full border border-slate-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </label>
        <label class="block">
          <span class="text-sm font-medium">Date de fin</span>
          <input type="date" name="date_fin" value="2026-12-24" placeholder="" class="w-full border border-slate-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </label>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
        <label class="block">
          <span class="text-sm font-medium">Prix par jour appliqué (centimes)</span>
          <input type="number" name="prix_par_jour_applique" value="25000" placeholder="25000" class="w-full border border-slate-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </label>
        <label class="block">
          <span class="text-sm font-medium">Caution (centimes)</span>
          <input type="number" name="caution" value="300000" placeholder="0" class="w-full border border-slate-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </label>
        </div>
        <label class="block">
          <span class="text-sm font-medium">Statut</span>
          <select name="statut" class="w-full border border-slate-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500"><option value="">-- Choisir --</option><option value="en_attente">En attente</option><option value="confirmee">Confirmée</option><option value="en_cours" selected>En cours</option><option value="terminee">Terminée</option><option value="annulee">Annulée</option></select>
        </label>
        <div class="flex gap-3 pt-2">
          <button class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">Enregistrer</button>
          <a href="index.php" class="px-5 py-2 rounded-lg border border-slate-300 hover:bg-slate-50">Annuler</a>
        </div>
      </form>
    </div>

  </main>

</body>
</html>
