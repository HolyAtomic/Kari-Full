<?php
require_once __DIR__ . "/../config/db.php";

$pdo = db();

$id = $_GET['id'] ?? null;
$errs = [];

if (!$id || !ctype_digit($id)) {
    redirect('index.php');
}

$st = $pdo->prepare("SELECT * FROM voitures WHERE id_voiture = ?");
$st->execute([$id]);
$voitures = $st->fetch(PDO::FETCH_ASSOC);

if (!$voitures) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $immatriculation = trim($_POST['immatriculation']);
    $marque = trim($_POST['marque']);
    $modele = trim($_POST['modele']);
    $annee = $_POST['annee'];
    $carburant = $_POST['carburant'];
    $couleur = trim($_POST['couleur']);
    $prix_par_jour = $_POST['prix_par_jour'];
    $kilometrage = $_POST['kilometrage'];

    if (!preg_match('/^\d{5}-[A-Z]-\d$/', $immatriculation)) {
        $errs[] = "Le format de l'immatriculation est invalide. Exemple : 12345-A-6.";
    }

    if (!preg_match('/^\d{4}$/', $annee)) {
        $errs[] = "L'année doit contenir exactement 4 chiffres.";
    }

    if ($prix_par_jour < 20000 || $prix_par_jour > 80000 || (int)$prix_par_jour != $prix_par_jour) {
        $errs[] = "Le prix par jour doit être un entier entre 20000 et 80000 centimes.";
    }

    if ($kilometrage < 0 || (int)$kilometrage != $kilometrage) {
        $errs[] = "Le kilométrage doit être un entier positif.";
    }

    if (empty($errs)) {

        $st = $pdo->prepare("UPDATE voitures SET immatriculation = ?, marque = ?, modele = ?, annee = ?, carburant = ?, couleur = ?, prix_par_jour = ?, kilometrage = ? WHERE id_voiture = ?");

        $st->execute([$immatriculation, $marque, $modele, $annee, $carburant, $couleur, $prix_par_jour, $kilometrage, $id]);

        redirect('index.php');
    }

    // $voitures = [
    //     'immatriculation' => $immatriculation,
    //     'marque' => $marque,
    //     'modele' => $modele,
    //     'annee' => $annee,
    //     'carburant' => $carburant,
    //     'couleur' => $couleur,
    //     'prix_par_jour' => $prix_par_jour,
    //     'kilometrage' => $kilometrage
    // ];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier un véhicule - Kraya</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 text-slate-800 min-h-screen">

<header class="bg-blue-700 text-white">
    <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center gap-4">
        <a href="../index.php" class="text-xl font-bold mr-4">Kraya</a>

        <nav class="flex flex-wrap gap-1 text-sm">
            <a href="../index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Accueil</a>
            <a href="../clients/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Clients</a>
            <a href="../vehicules/index.php" class="px-3 py-2 rounded-lg bg-white/20 font-semibold">Véhicules</a>
            <a href="../reservations/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Réservations</a>
            <a href="../paiements/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Paiements</a>
            <a href="../entretiens/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Entretiens</a>
        </nav>
    </div>
</header>

<main class="max-w-6xl mx-auto px-4 py-8">

    <div class="max-w-xl mx-auto bg-white rounded-xl shadow p-6">

        <h1 class="text-2xl font-bold mb-4">Modifier un véhicule</h1>

        <?php foreach ($errs as $v): ?>
            <p class="bg-red-100 text-red-800 p-3 rounded-lg mb-4">
                <?= e($v) ?>
            </p>
        <?php endforeach; ?>

        <form method="post" class="space-y-4">

            <label class="block">
                <span class="text-sm font-medium">Immatriculation</span>
                <input type="text" name="immatriculation"
                    value="<?= e($voitures['immatriculation']) ?>"
                    class="w-full border border-slate-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </label>

            <div class="grid sm:grid-cols-2 gap-4">

                <label class="block">
                    <span class="text-sm font-medium">Marque</span>
                    <input type="text" name="marque"
                        value="<?= e($voitures['marque']) ?>"
                        class="w-full border border-slate-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </label>

                <label class="block">
                    <span class="text-sm font-medium">Modèle</span>
                    <input type="text" name="modele"
                        value="<?= e($voitures['modele']) ?>"
                        class="w-full border border-slate-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </label>

            </div>

            <div class="grid sm:grid-cols-2 gap-4">

                <label class="block">
                    <span class="text-sm font-medium">Année</span>
                    <input type="number" name="annee"
                        value="<?= e($voitures['annee']) ?>"
                        class="w-full border border-slate-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </label>

                <label class="block">
                    <span class="text-sm font-medium">Carburant</span>

                    <select name="carburant"
                        class="w-full border border-slate-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">

                        <option value="Essence" <?= $voitures['carburant'] === 'Essence' ? 'selected' : '' ?>>Essence</option>
                        <option value="Diesel" <?= $voitures['carburant'] === 'Diesel' ? 'selected' : '' ?>>Diesel</option>
                        <option value="Hybride" <?= $voitures['carburant'] === 'Hybride' ? 'selected' : '' ?>>Hybride</option>
                        <option value="Electrique" <?= $voitures['carburant'] === 'Electrique' ? 'selected' : '' ?>>Électrique</option>

                    </select>
                </label>

            </div>

            <div class="grid sm:grid-cols-2 gap-4">

                <label class="block">
                    <span class="text-sm font-medium">Couleur</span>
                    <input type="text" name="couleur"
                        value="<?= e($voitures['couleur']) ?>"
                        class="w-full border border-slate-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </label>

                <label class="block">
                    <span class="text-sm font-medium">Kilométrage</span>
                    <input type="number" name="kilometrage"
                        value="<?= e($voitures['kilometrage']) ?>"
                        class="w-full border border-slate-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </label>

            </div>

            <label class="block">
                <span class="text-sm font-medium">Prix par jour (en centimes, 20000 à 80000)</span>
                <input type="number" name="prix_par_jour"
                    value="<?= e($voitures['prix_par_jour']) ?>"
                    class="w-full border border-slate-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </label>

            <div class="flex gap-3 pt-2">

                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">
                    Enregistrer
                </button>

                <a href="index.php"
                    class="px-5 py-2 rounded-lg border border-slate-300 hover:bg-slate-50">
                    Annuler
                </a>

            </div>

        </form>

    </div>

</main>

</body>
</html>