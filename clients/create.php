<?php
require_once __DIR__ . '/../config/db.php';
$pdo = db();

$erreurs = [];

$client = [
    'nom' => '',
    'prenom' => '',
    'telephone' => '',
    'email' => '',
    'ville' => '',
    'date_obtention_permis' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $telephone = $_POST['telephone'];
    $date_obtention_permis = $_POST['date_obtention_permis'];
    $email = $_POST['email'];
    $ville = $_POST['ville'];
    // $client = $_POST;

    if(strlen($nom) < 2 || strlen($nom) > 40)  {
        $erreurs[] = "Le nom doit contenir entre 2 et 40 caractères.";
    }
    if(!preg_match('/^06\d{8}$/', $telephone)) {
        $erreurs[] = "Le téléphone doit être au format 06XXXXXXXX.";
    }
    if($ville == ""){
      $ville = null;
    }
    if($email == ""){
      $email = null;
    }
    if($date_obtention_permis == ""){
      $date_obtention_permis = null;
    }

    if (empty($erreurs)) {
        $st = $pdo->prepare("INSERT INTO clients (nom, prenom, telephone, email, ville, date_obtention_permis) VALUES (?, ?, ?, ?, ?, ?)");
        $st->execute([$nom, $prenom, $telephone, $email, $ville, $date_obtention_permis]);
        redirect('index.php');
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ajouter un client - Kraya</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">

  <header class="bg-blue-700 text-white">
    <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center gap-4">
      <a href="../index.php" class="text-xl font-bold mr-4">Kraya</a>
      <nav class="flex flex-wrap gap-1 text-sm">
        <a href="../index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Accueil</a>
        <a href="../clients/index.php" class="px-3 py-2 rounded-lg bg-white/20 font-semibold">Clients</a>
        <a href="../vehicules/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Véhicules</a>
        <a href="../reservations/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Réservations</a>
        <a href="../paiements/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Paiements</a>
        <a href="../entretiens/index.php" class="px-3 py-2 rounded-lg hover:bg-white/10">Entretiens</a>
      </nav>
    </div>
  </header>

  <main class="max-w-6xl mx-auto px-4 py-8">
    <div class="max-w-xl mx-auto bg-white rounded-xl shadow p-6">
      <h1 class="text-2xl font-bold mb-4">Ajouter un client</h1>

      <!-- Les erreurs -->
      <?php foreach ($erreurs as $m): ?>
        <p class="bg-red-100 text-red-800 p-3 rounded-lg mb-2"><?= e($m) ?></p>
      <?php endforeach; ?>

      <form method="post" class="space-y-4">
        <div class="grid sm:grid-cols-2 gap-4">
          <label class="block">
            <span class="text-sm font-medium">Nom</span>
            <input type="text" name="nom" value="<?= e($client['nom']) ?>" class="w-full border border-slate-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
          </label>
          <label class="block">
            <span class="text-sm font-medium">Prénom</span>
            <input type="text" name="prenom" value="<?= e($client['prenom']) ?>" class="w-full border border-slate-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
          </label>
        </div>

        <label class="block">
          <span class="text-sm font-medium">Téléphone</span>
          <input type="text" name="telephone" value="<?= e($client['telephone']) ?>" placeholder="06XXXXXXXX" class="w-full border border-slate-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </label>

        <label class="block">
          <span class="text-sm font-medium">Email (facultatif)</span>
          <input type="email" name="email" value="<?= e($client['email']) ?>" class="w-full border border-slate-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </label>

        <div class="grid sm:grid-cols-2 gap-4">
          <label class="block">
            <span class="text-sm font-medium">Ville (facultatif)</span>
            <input type="text" name="ville" value="<?= e($client['ville']) ?>" class="w-full border border-slate-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
          </label>
          <label class="block">
            <span class="text-sm font-medium">Date du permis (facultatif)</span>
            <input type="date" name="date_obtention_permis" value="<?= e($client['date_obtention_permis']) ?>" class="w-full border border-slate-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
          </label>
        </div>

        <div class="flex gap-3 pt-2">
          <button class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">Enregistrer</button>
          <a href="index.php" class="px-5 py-2 rounded-lg border border-slate-300 hover:bg-slate-50">Annuler</a>
        </div>
      </form>
    </div>
  </main>

</body>
</html>