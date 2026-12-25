<?php
session_start();

// Protection de la page
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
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
    <title>Dashboard - Médiathèque</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <div class="flex min-h-screen">

        <?php include __DIR__ . '/includes/header.php'; ?>

        <main class="flex-1 p-8">

            <h1 class="text-2xl font-bold mb-2">
                Dashboard
            </h1>

            <p class="text-gray-600 mb-8">
                Bienvenue <?= htmlspecialchars($username) ?> !
            </p>

            <!-- Statistiques -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                <div class="bg-white p-6 rounded-xl shadow">
                    <h3 class="text-gray-500 text-sm">Total des ouvrages</h3>
                    <p class="text-3xl font-bold text-blue-600 mt-2">
                        <?= $totalOuvrages ?>
                    </p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow">
                    <h3 class="text-gray-500 text-sm">Total des adhérents</h3>
                    <p class="text-3xl font-bold text-green-600 mt-2">
                        <?= $totalAdherents ?>
                    </p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow">
                    <h3 class="text-gray-500 text-sm">Emprunts en cours</h3>
                    <p class="text-3xl font-bold text-orange-500 mt-2">
                        <?= $empruntsEnCours ?>
                    </p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow">
                    <h3 class="text-gray-500 text-sm">Emprunts en retard</h3>
                    <p class="text-3xl font-bold text-red-600 mt-2">
                        <?= $empruntsEnRetard ?>
                    </p>
                </div>

            </div>

            <!-- Derniers emprunts -->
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
                        <?php if (empty($derniersEmprunts)): ?>
                            <tr>
                                <td colspan="4" class="p-3 text-center text-gray-500">
                                    Aucun emprunt trouvé.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($derniersEmprunts as $emprunt): ?>
                                <tr class="border-b">

                                    <td class="p-3">
                                        <?= htmlspecialchars($emprunt['id']) ?>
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
                        <?php endif; ?>
                    </tbody>

                </table>

            </div>

        </main>

    </div>

</body>
</html>