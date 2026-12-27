<?php 
session_start();
//protection de la page
if(!isset($_SESSION['username'])){
    header('Location:login.php');
    exit;
}

require_once __DIR__.'/functions/dashboard.php';
//recuperer l'id
$id = $_GET['id']??0;
$sql="SELECT * FROM ouvrages WHERE id =?";
$stmt=$pdo->prepare($sql);
$stmt->execute([$id]);
$ouvrage=$stmt->fetch();
if(!$ouvrage){
    die("Ouvrage introuvable");
}
$erreur = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        $sql = "DELETE FROM ouvrages WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        header('Location: catalogue.php');
        exit;

    } catch (PDOException $e) {
        $erreur = "Impossible de supprimer cet ouvrage car il possède des emprunts.";
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer un ouvrage</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-xl shadow max-w-md w-full">

        <h1 class="text-xl font-bold mb-4">
            Confirmation de suppression
        </h1>

        <p class="mb-6">
            Voulez-vous vraiment supprimer cet ouvrage :
            <strong><?= htmlspecialchars($ouvrage['titre']) ?></strong> ?
        </p>

               <form method="POST" action="">
            <div class="flex items-center gap-3">

                <button type="submit"
                    class="bg-red-600 text-white px-5 py-2 rounded">
                    Oui, supprimer
                </button>

                <a href="catalogue.php"
                    class="bg-gray-300 px-5 py-2 rounded">
                    Annuler
                </a>

            </div>
        </form>

        <?php if ($erreur != ""): ?>
            <a href="catalogue.php"
                class="inline-block mt-4 bg-gray-300 px-5 py-2 rounded">
                Retour au catalogue
            </a>
        <?php endif; ?>

    </div>

</body>
</html>
