
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kari — Gestion de location</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>

<body class="bg-slate-50 text-slate-800">

<div class="min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-slate-950 text-white flex flex-col p-6">

        <div class="mb-10">
            <h1 class="text-2xl font-extrabold tracking-tight">
                kari<span class="text-indigo-400">.</span>
            </h1>
            <p class="text-xs text-slate-400 mt-1">Car Rental Management</p>
        </div>

        <p class="text-xs uppercase tracking-wider text-slate-500 mb-4">
            Menu principal
        </p>

        <nav class="space-y-2">

            <a href="index.php"
               class="flex items-center gap-3 bg-indigo-600 text-white px-4 py-3 rounded-xl">
                <span>▦</span> Dashboard
            </a>

            <a href="clients/index.php"
               class="flex items-center gap-3 text-slate-300 hover:bg-slate-800 px-4 py-3 rounded-xl">
                <span>♙</span> Clients
            </a>

            <a href="vehicules/index.php"
               class="flex items-center gap-3 text-slate-300 hover:bg-slate-800 px-4 py-3 rounded-xl">
                <span>🚗</span> Véhicules
            </a>

            <a href="reservations/index.php"
               class="flex items-center gap-3 text-slate-300 hover:bg-slate-800 px-4 py-3 rounded-xl">
                <span>▤</span> Réservations
            </a>

            <a href="paiements/index.php"
               class="flex items-center gap-3 text-slate-300 hover:bg-slate-800 px-4 py-3 rounded-xl">
                <span>€</span> Paiements
            </a>

            <a href="entretiens/index.php"
               class="flex items-center gap-3 text-slate-300 hover:bg-slate-800 px-4 py-3 rounded-xl">
                <span>⚙</span> Entretiens
            </a>

        </nav>

        <div class="mt-auto border-t border-slate-800 pt-5">
            <p class="text-sm font-medium">Kari Management</p>
            <p class="text-xs text-slate-500 mt-1">Nador, Maroc</p>
        </div>

    </aside>

    <!-- Main content -->
    <main class="flex-1 p-8">

        <!-- Header -->
        <header class="flex justify-between items-center mb-10">

            <div>
                <p class="text-sm text-slate-500">Lundi, 21 Décembre 2026</p>
                <h2 class="text-2xl font-bold mt-1">Dashboard</h2>
                <p class="text-sm text-slate-500 mt-1">
                    Bienvenue sur votre espace de gestion.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold">
                    H
                </div>
                <div>
                    <p class="text-sm font-semibold">Hassan</p>
                    <p class="text-xs text-slate-500">Gérant</p>
                </div>
            </div>

        </header>

        <!-- Statistics -->
        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">

            <div class="bg-white border border-slate-200 rounded-2xl p-6">
                <p class="text-sm text-slate-500">Total clients</p>
                <h3 class="text-3xl font-bold mt-3">48</h3>
                <p class="text-xs text-emerald-600 mt-2">Clients enregistrés</p>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-6">
                <p class="text-sm text-slate-500">Véhicules</p>
                <h3 class="text-3xl font-bold mt-3">12</h3>
                <p class="text-xs text-slate-500 mt-2">Flotte totale</p>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-6">
                <p class="text-sm text-slate-500">Réservations</p>
                <h3 class="text-3xl font-bold mt-3">08</h3>
                <p class="text-xs text-indigo-600 mt-2">En cours</p>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-6">
                <p class="text-sm text-slate-500">Revenus encaissés</p>
                <h3 class="text-3xl font-bold mt-3">12,500</h3>
                <p class="text-xs text-slate-500 mt-2">MAD</p>
            </div>

        </section>

        <!-- Recent reservations -->
        <section class="bg-white border border-slate-200 rounded-2xl overflow-hidden">

            <div class="p-6 flex justify-between items-center border-b border-slate-100">

                <div>
                    <h3 class="font-bold text-lg">Réservations récentes</h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Suivi des dernières réservations.
                    </p>
                </div>

                <a href="reservations/index.php"
                   class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                    Voir tout →
                </a>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th class="px-6 py-4">Client</th>
                            <th class="px-6 py-4">Véhicule</th>
                            <th class="px-6 py-4">Début</th>
                            <th class="px-6 py-4">Fin</th>
                            <th class="px-6 py-4">Statut</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        <tr>
                            <td class="px-6 py-4 font-medium">Ahmed Karim</td>
                            <td class="px-6 py-4">Dacia Logan</td>
                            <td class="px-6 py-4">21/12/2026</td>
                            <td class="px-6 py-4">24/12/2026</td>
                            <td class="px-6 py-4">
                                <span class="bg-emerald-50 text-emerald-700 px-3 py-1 rounded-full text-xs">
                                    Confirmée
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td class="px-6 py-4 font-medium">Youssef Amrani</td>
                            <td class="px-6 py-4">Renault Clio</td>
                            <td class="px-6 py-4">22/12/2026</td>
                            <td class="px-6 py-4">25/12/2026</td>
                            <td class="px-6 py-4">
                                <span class="bg-amber-50 text-amber-700 px-3 py-1 rounded-full text-xs">
                                    En attente
                                </span>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

</body>
</html>
