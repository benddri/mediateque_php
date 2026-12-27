<?php 
session_start();
//protection de la page
if(!isset($_SESSION['username'])){
    header('Location:login.php');
    exit;
}

require_once __DIR__.'/functions/dashboard.php';
//recuperer l'id

$id =$_GET['id']?? 0;
//recupere l'ouvrage
$sql  ="SELECT * FROM ouvrages WHERE id=?";
$stmt =$pdo->prepare($sql);
$stmt->execute([$id]);
$ouvrage =$stmt->fetch();
//vériifier si ouvrage exest 
if(!$ouvrage){
    die("ouvrage introuvable");
}
if($_SERVER['REQUEST_METHOD']=== 'POST'){
    $titre=trim($_POST['titre']);
    $auteur = trim($_POST['auteur']);
    $isbn=trim($_POST['isbn']);
    $anne= $_POST['annee_publication'];
    $nombre=$_POST['nombre_exemplaires'];
    $erreurs = [];

if ($titre === '') {
    $erreurs[] = "Le titre est obligatoire.";
}

if ($auteur === '') {
    $erreurs[] = "L'auteur est obligatoire.";
}

if (!preg_match('/^[0-9]{13}$/', $isbn)) {
    $erreurs[] = "L'ISBN doit contenir 13 chiffres.";
}

if (
    !filter_var($anne, FILTER_VALIDATE_INT) ||
    $anne < 1400 ||
    $anne > 2100
) {
    $erreurs[] = "Année invalide.";
}

if (
    !filter_var($nombre, FILTER_VALIDATE_INT) ||
    $nombre < 0
) $erreur = "";

if ($titre == "") {
    $erreur = "Le titre est obligatoire.";
}
elseif ($auteur == "") {
    $erreur = "L'auteur est obligatoire.";
}
elseif (strlen($isbn) != 13) {
    $erreur = "L'ISBN doit contenir 13 chiffres.";
}
elseif ($anne < 1400 || $anne > 2100) {
    $erreur = "Année invalide.";
}
elseif ($nombre < 0) {
    $erreur = "Nombre d'exemplaires invalide.";
}
if ($erreur == "") {

    $sql = "UPDATE ouvrages 
            SET titre = ?, auteur = ?, isbn = ?, 
                annee_publication = ?, nombre_exemplaires = ?
            WHERE id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $titre,
        $auteur,
        $isbn,
        $anne,
        $nombre,
        $id
    ]);

    header('Location: catalogue.php');
    exit;
}
    }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un ouvrage</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-8">

    <div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow">
        <h1 class="text-2xl font-bold mb-6">Modifier un ouvrage</h1>
        <?php if(!empty($erreur)):?>
            <p><?= htmlspecialchars($erreur) ?></p> 
            <?php endif; ?>php

        <form method="POST" action="">

            <label>Titre</label>
            <input type="text" name="titre"
                value="<?= htmlspecialchars($ouvrage['titre']) ?>"
                class="w-full border p-2 mb-4 rounded">

            <label>Auteur</label>
            <input type="text" name="auteur"
                value="<?= htmlspecialchars($ouvrage['auteur']) ?>"
                class="w-full border p-2 mb-4 rounded">

            <label>ISBN</label>
            <input type="text" name="isbn"
                value="<?= htmlspecialchars($ouvrage['isbn']) ?>"
                class="w-full border p-2 mb-4 rounded">

            <label>Année de publication</label>
            <input type="number" name="annee_publication"
                value="<?= htmlspecialchars($ouvrage['annee_publication']) ?>"
                class="w-full border p-2 mb-4 rounded">

            <label>Nombre d'exemplaires</label>
            <input type="number" name="nombre_exemplaires"
                value="<?= htmlspecialchars($ouvrage['nombre_exemplaires']) ?>"
                class="w-full border p-2 mb-4 rounded">

            <button type="submit"
                class="bg-violet-600 text-white px-5 py-2 rounded">
                Enregistrer les modifications
            </button>
            <a href="./catalogue.php"
                class="bg-red-600 text-white px-5 py-2 rounded">
               Cancel
        </a>

        </form>
    </div>

</body>
</html>
