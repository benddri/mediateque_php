<?php
session_start();

// 2. PROTECTION DE LA PAGE :
if (!isset($_SESSION['username'])) {
    header('Location: login.php'); // On le redirige vers le formulaire de connexion
    exit;
}
require_once __DIR__ . '/functions/dashboard.php';


$username = $_SESSION['username'];
$totalOuvrages = getTotalOuvrages($pdo);
$totalAdherents = getTotalAdherents($pdo);
$empruntsEnCours = getEmprintEncours($pdo);
$empruntsEnRetard = getEmpruntsEnRetard($pdo);
$derniersEmprunts = getDerniersEmprunts($pdo);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Accueil - Espace Membre</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen p-8">

    <div class="max-w-6xl mx-auto">

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-8">

            <!-- Card 1 -->
            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="text-gray-500 text-sm">Total des ouvrages</h3>
                <p class="text-3xl font-bold text-blue-600 mt-2">
                    <?= $totalOuvrages ?>
                </p>
            </div>

            <!-- Card 2 -->
            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="text-gray-500 text-sm">Total des adhérents</h3>
                <p class="text-3xl font-bold text-green-600 mt-2">
                    <?= $totalAdherents ?>
                </p>
            </div>

            <!-- Card 3 -->
            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="text-gray-500 text-sm">Emprunts en cours</h3>
                <p class="text-3xl font-bold text-orange-500 mt-2">
                    <?= $empruntsEnCours ?>
                </p>
            </div>

            <!-- Card 4 -->
            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="text-gray-500 text-sm">Emprunts en retard</h3>
                <p class="text-3xl font-bold text-red-600 mt-2">
                    <?= $empruntsEnRetard ?>
                </p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow mt-8">

                <h2 class="text-xl font-bold mb-4">
                    Derniers emprunts
                </h2>

                <table class="w-full text-left border-collapse">

                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-3">ID</th>
                            <th class="p-3">Adhérent</th>
                            <th class="p-3">Ouvrage</th>
                            <th class="p-3">Date de sortie</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($derniersEmprunts as $emprunt): ?>
                            <tr class="border-b">

                                <td class="p-3">
                                    <?= $emprunt['id'] ?>
                                </td>

                                <td class="p-3">
                                    <?= htmlspecialchars($emprunt['prenom'] . ' ' . $emprunt['nom']) ?>
                                </td>

                                <td class="p-3">
                                    <?= htmlspecialchars($emprunt['titre']) ?>
                                </td>

                                <td class="p-3">
                                    <?= htmlspecialchars($emprunt['date_sortie']) ?>
                                </td>

                            </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>

            </div>

        </div>
    </div>

</body>

</html>