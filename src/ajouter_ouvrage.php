
<?php
require_once __DIR__ . '/db.php';

// Récupérer les catégories
$sql = "SELECT id, libelle FROM categories";
$stmt = $pdo->query($sql);
$categories = $stmt->fetchAll();

// Initialiser les erreurs
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupérer les données du formulaire
    $titre = trim($_POST['titre']);
    $auteur = trim($_POST['auteur']);
    $isbn = trim($_POST['isbn']);
    $annee = $_POST['annee_publication'];
    $nombre = $_POST['nombre_exemplaires'];
    $categoriesSelectionnees = $_POST['categories'] ?? [];

    // Vérifier le titre
    if ($titre === '') {
        $erreurs[] = "Le titre est obligatoire.";
    }

    // Vérifier l'auteur
    if ($auteur === '') {
        $erreurs[] = "L'auteur est obligatoire.";
    }

    // Vérifier ISBN
    if (!preg_match('/^[0-9]{13}$/', $isbn)) {
        $erreurs[] = "L'ISBN doit contenir 13 chiffres.";
    }

    // Vérifier l'année
    if (
        !filter_var($annee, FILTER_VALIDATE_INT) ||
        $annee < 1400 ||
        $annee > 2100
    ) {
        $erreurs[] = "Année invalide.";
    }

    // Vérifier le nombre d'exemplaires
    if (
        !filter_var($nombre, FILTER_VALIDATE_INT) ||
        $nombre < 0
    ) {
        $erreurs[] = "Nombre d'exemplaires invalide.";
    }

    // Vérifier les catégories
    if (empty($categoriesSelectionnees)) {
        $erreurs[] = "Choisissez au moins une catégorie.";
    }

    // Ajouter l'ouvrage si aucune erreur
    if (empty($erreurs)) {

        $sql = "INSERT INTO ouvrages
                (titre, auteur, isbn, annee_publication, nombre_exemplaires)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $titre,
            $auteur,
            $isbn,
            $annee,
            $nombre
        ]);

        $ouvrageId = $pdo->lastInsertId();

        // Ajouter les catégories
        $sql = "INSERT INTO ouvrage_categorie
                (ouvrage_id, categorie_id)
                VALUES (?, ?)";

        $stmt = $pdo->prepare($sql);

        foreach ($categoriesSelectionnees as $categorieId) {
            $stmt->execute([$ouvrageId, $categorieId]);
        }

        echo "Ouvrage ajouté avec succès !";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un ouvrage</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-slate-100 py-10 px-4">

    <main class="max-w-3xl mx-auto">
        <div class="bg-white rounded-2xl shadow-lg p-8">

            <div class="mb-8">
                <h1 class="text-2xl font-bold text-slate-800">
                    Ajouter un ouvrage
                </h1>
                <p class="text-slate-500 mt-2">
                    Remplissez les informations du nouvel ouvrage.
                </p>
            </div>

            <form method="POST" action="" class="space-y-5">

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Titre
                    </label>
                    <input type="text" name="titre" required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Auteur
                    </label>
                    <input type="text" name="auteur" required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        ISBN
                    </label>
                    <input type="text" name="isbn" required maxlength="13"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Année de publication
                        </label>
                        <input type="number" name="annee_publication" required
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Nombre d'exemplaires
                        </label>
                        <input type="number" name="nombre_exemplaires" min="0" required
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div>
                    <?php if (!empty($erreurs)): ?>
                        <div class="bg-red-50 text-red-600 p-4 rounded-lg mb-5">
                            <?php foreach ($erreurs as $erreur): ?>
                                <p><?= htmlspecialchars($erreur) ?></p>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <h3 class="text-sm font-semibold text-slate-700 mb-3">
                        Catégories
                    </h3>

                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        <?php foreach ($categories as $categorie): ?>
                            <label class="flex items-center gap-2 p-3 rounded-lg border border-slate-200 hover:bg-blue-50 cursor-pointer">
                                <input type="checkbox"
                                    name="categories[]"
                                    value="<?= $categorie['id'] ?>"
                                    class="w-4 h-4 accent-blue-600">
                                <span class="text-sm text-slate-700">
                                    <?= htmlspecialchars($categorie['libelle']) ?>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-5 border-t border-slate-200">
                    <a href="catalogue.php"
                        class="px-5 py-3 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100">
                        Annuler
                    </a>

                    <button type="submit"
                        class="px-6 py-3 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700">
                        Ajouter l'ouvrage
                    </button>
                </div>

            </form>
        </div>
    </main>

</body>

</html>