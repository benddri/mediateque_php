<?php
session_start();

// 2. PROTECTION DE LA PAGE :
if (!isset($_SESSION['username'])) {
    header('Location: login.php'); // On le redirige vers le formulaire de connexion
    exit;                          
}


$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - Espace Membre</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-md text-center w-96">
        <!-- htmlspecialchars() évite l'exécution de code HTML/JS malveillant (faille XSS) -->
        <h1 class="text-2xl font-bold text-green-600 mb-3">
            Bienvenue, <?= htmlspecialchars($username) ?> !
        </h1>

        <p class="text-gray-600 mb-6">
            Vous êtes connecté avec succès à l'application PHP + PDO + MySQL.
        </p>

        <!-- Lien vers logout.php pour détruire la session -->
        <a href="logout.php" class="inline-block bg-red-600 text-white px-5 py-2 rounded hover:bg-red-700 font-medium">
            Se déconnecter
        </a>
    </div>
</body>
</html>
