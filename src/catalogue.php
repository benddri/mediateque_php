<?php
session_start();
// 2. PROTECTION DE LA PAGE :
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/functions/dashboard.php';
$username = $_SESSION['username'];
$serch = $_GET['search']??'';
if(empty ($serch)){
$lesOuvrages = getAllOuvrages($pdo);
}
else {
    $lesOuvrages= RecherchOuvrage($pdo,$serch);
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

            <h1 class="text-2xl font-bold mb-6">
                Catalogue des ouvrages
            </h1>
    <form action="" method="GET"
    class="flex flex-col sm:flex-row gap-3 mb-6 max-w-xl">

    <input
        type="text"
        name="search"
        placeholder="Rechercher par titre ou auteur..."
        value="<?= htmlspecialchars($serch) ?>"
        class="flex-1 px-4 py-3 border border-gray-300 rounded-lg
               focus:outline-none focus:ring-2 focus:ring-blue-500
               focus:border-blue-500 shadow-sm"
    >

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
                <tr class="bg-gray-100">
                    <th class="p-3">ID</th>
                    <th class="p-3">Auteur</th>
                    <th class="p-3">Titre</th>
                    <th class="p-3">ISBN</th>
                    <th class="p-3">Année</th>
                    <th class="p-3">Exemplaires</th>

                </tr>

            </thead>




            <tbody>
                <?php if(empty($lesOuvrages)):?>
                <tr>
                    <td colspan="6" class="p-4,text-center text-red-600">Aucun ouvrage trouvé</td>
                </tr>
                <?php else: ?>
                <?php endif;?>
                <?php foreach ($lesOuvrages as $ouvrge): ?>
                    <tr class="border-b">

                        <td class="p-3">
                            <?= $ouvrge['id'] ?>
                        </td>

                        <td class="p-3">
                            <?= htmlspecialchars($ouvrge['auteur'])  ?>
                        </td>

                        <td class="p-3">
                            <?= htmlspecialchars($ouvrge['titre']) ?>
                        </td>
                        <td class="p-3">
                            <?= htmlspecialchars($ouvrge['isbn']) ?>
                        </td>

                        <td class="p-3">
                            <?= htmlspecialchars($ouvrge['annee_publication']) ?>
                        </td>
                        <td class="p-3">
                            <?= htmlspecialchars($ouvrge['nombre_exemplaires']) ?>
                        </td>

                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>

</body>

</html>