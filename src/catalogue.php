<?php
session_start();
// 2. PROTECTION DE LA PAGE :
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/functions/dashboard.php';
$username = $_SESSION['username'];
$serch = $_GET['search'] ?? '';
if (empty($serch)) {
    $lesOuvrages = getAllOuvrages($pdo);
} else {
    $lesOuvrages = RecherchOuvrage($pdo, $serch);
}

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Catalogue des ouvrages</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <div class="flex min-h-screen">

        <?php include __DIR__ . '/includes/header.php'; ?>

        <main class="flex-1 p-6">

            <div class="flex justify-between items-center mb-6">

    <h1 class="text-2xl font-bold">
        Catalogue des ouvrages
    </h1>

    <a href="ajouter_ouvrage.php"
       class="bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700">
        + Ajouter un ouvrage
    </a>

</div>
            <form action="" method="GET"
                class="flex flex-col sm:flex-row gap-3 mb-6 max-w-xl">

                <input
                    type="text"
                    name="search"
                    placeholder="Rechercher par titre ou auteur..."
                    value="<?= htmlspecialchars($serch) ?>"
                    class="flex-1 px-4 py-3 border border-gray-300 rounded-lg
               focus:outline-none focus:ring-2 focus:ring-blue-500
               focus:border-blue-500 shadow-sm">

                <button
                    type="submit"
                    class="px-6 py-3 bg-blue-600 text-white font-semibold
               rounded-lg hover:bg-blue-700 transition duration-200
               shadow-sm">
                    Rechercher
                </button>

            </form>
            <div class="bg-white rounded-xl shadow p-6 overflow-x-auto">



                <table class="w-full text-left border-collapse">


                    <thead>
                        <tr class="bg-slate-100 text-slate-700">
                            <th class="p-4">ID</th>
                            <th class="p-4">Auteur</th>
                            <th class="p-4">Titre</th>
                            <th class="p-4">ISBN</th>
                            <th class="p-4">Année</th>
                            <th class="p-4">Exemplaires</th>
                            <th class="p-4 text-center">Actions</th>
                        </tr>
                    </thead>




                    <tbody>
                        <?php if (empty($lesOuvrages)): ?>

                            <tr>
                                <td colspan="7" class="p-6 text-center text-slate-500">
                                    Aucun ouvrage trouvé
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($lesOuvrages as $ouvrge): ?>

                                <tr class="border-b border-slate-100 hover:bg-slate-50">

                                    <td class="p-4">
                                        <?= $ouvrge['id'] ?>
                                    </td>

                                    <td class="p-4">
                                        <?= htmlspecialchars($ouvrge['auteur']) ?>
                                    </td>

                                    <td class="p-4 font-medium text-slate-800">
                                        <?= htmlspecialchars($ouvrge['titre']) ?>
                                    </td>

                                    <td class="p-4">
                                        <?= htmlspecialchars($ouvrge['isbn']) ?>
                                    </td>

                                    <td class="p-4">
                                        <?= htmlspecialchars($ouvrge['annee_publication']) ?>
                                    </td>

                                    <td class="p-4">
                                        <?= htmlspecialchars($ouvrge['nombre_exemplaires']) ?>
                                    </td>

                                    <td class="p-4">
                                        <div class="flex items-center justify-center gap-2">

                                            <a href="modifier_ouvrage.php?id=<?= $ouvrge['id'] ?>"
                                                class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-violet-100 text-violet-700 font-medium hover:bg-violet-200 transition">
                                                Modifier
                                            </a>

                                            <a href="supprimer_ouvrage.php?id=<?= $ouvrge['id'] ?>"
                                                class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-slate-200 text-slate-700 font-medium hover:bg-slate-300 transition">
                                                Supprimer
                                            </a>

                                        </div>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>
                    </tbody>
                </table>

            </div>

</body>

</html>